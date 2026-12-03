<?php

// Lot 50 : partie 9 : machine learning supervisé (arbres, ensembles, voisins, SVM, Bayes naïf).

return [
    'taxonomies' => [],
    'fiches' => [
        [
            'slug' => 'arbre-decision',
            'title' => 'Arbre de décision (CART)',
            'level' => 'debutant',
            'summary' => 'Classer des observations avec une suite de questions simples du type « mesure ≤ seuil », apprises sur les données.',
            'principle' => 'Un arbre de décision découpe les données en posant, à chaque nœud, la question qui sépare le mieux les classes : « la longueur du pétale est-elle ≤ 2,45 cm ? ». L’algorithme CART (Classification And Regression Trees) choisit la question qui rend les groupes obtenus les plus purs possible. La pureté se mesure avec l’indice de Gini (probabilité de se tromper en tirant une étiquette au hasard dans le nœud) ou avec l’entropie (quantité de désordre). Le découpage continue jusqu’à une règle d’arrêt : profondeur maximale, effectif minimal par feuille… Un arbre trop profond apprend le bruit : c’est l’overfitting (surapprentissage). L’élagage (pruning) supprime les branches qui n’améliorent pas assez la pureté, grâce à un paramètre de complexité (ccp_alpha en Python, cp en R). L’arbre se lit de la racine vers les feuilles : chaque chemin est une règle « si… alors… ».',
            'when_to_use' => [
                'Vous voulez un modèle lisible, que l’on peut expliquer par des règles « si… alors… » à un public non spécialiste.',
                'Les variables sont de natures différentes et les relations sont non linéaires ou comportent des seuils.',
                'Vous cherchez une première référence avant des modèles d’ensemble (bagging, forêt aléatoire, boosting).',
            ],
            'when_to_avoid' => [
                'Vous avez besoin de prédictions stables : un petit changement de données peut produire un arbre très différent.',
                'La frontière entre classes est une droite oblique ou une courbe douce : l’arbre l’approche par de nombreux paliers.',
                'La performance prime sur la lisibilité : une forêt aléatoire ou un boosting fera presque toujours mieux.',
            ],
            'result_reading' => 'En Python, export_text affiche l’arbre en retrait : la racine teste « petal length <= 2.45 », ce qui isole toutes les setosa. Les fleurs restantes sont séparées par la longueur (seuil 4.85) puis la largeur du pétale (seuil 1.70). Sur les 38 fleurs du test, l’exactitude vaut 0.895 : la matrice de confusion (lignes = vraies classes) montre 1 versicolor prédite virginica et 3 virginica prédites versicolor ; setosa n’est jamais confondue. En R, print décrit chaque nœud : numéro, règle, effectif, nombre d’erreurs (loss), classe majoritaire et proportions des classes. Le nœud 2 (Petal.Length < 2.45) contient 37 setosa sans erreur ; les nœuds 6 et 7, coupés à Petal.Width = 1.75, ne contiennent chacun qu’une erreur (97,3 % de pureté). L’astérisque signale une feuille. L’exactitude R vaut 0.897 sur 39 fleurs, avec 4 virginica classées versicolor. Les deux langages ne tirent pas les mêmes fleurs pour le test (générateurs aléatoires différents, 38 contre 39 fleurs) : les arbres et les chiffres diffèrent légèrement, sans contradiction.',
            'report_sentence' => 'Un arbre de décision CART (critère de Gini, profondeur maximale 3, élagage ccp_alpha = 0,01) obtient une exactitude de [0,895] sur le jeu de test stratifié ; les erreurs portent uniquement sur la distinction entre versicolor et virginica.',
            'common_errors' => [
                'Laisser l’arbre pousser sans limite (max_depth=None, cp = 0) : il apprend parfaitement l’entraînement et généralise mal.',
                'Interpréter la variable de la racine comme la « cause » de la classe : l’arbre décrit une association dans ces données.',
                'Croire que l’arbre obtenu est unique : un autre découpage ou une autre graine peut changer les seuils et les variables choisies.',
                'Choisir ccp_alpha ou cp en regardant le jeu de test, au lieu d’une validation croisée sur l’entraînement.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => 'decision-tree',
            'taxonomies' => ['domaine-machine-learning', 'objectif-classification', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn', 'outil-rpart'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
|--- petal length <= 2.45
|   |--- class: setosa
|--- petal length >  2.45
|   |--- petal length <= 4.85
|   |   |--- class: versicolor
|   |--- petal length >  4.85
|   |   |--- petal width <= 1.70
|   |   |   |--- class: versicolor
|   |   |--- petal width >  1.70
|   |   |   |--- class: virginica

Exactitude : 0.895
Matrice de confusion (lignes = vraies classes) :
[[12  0  0]
 [ 0 12  1]
 [ 0  3 10]]
OUTPUT,
                    'code' => <<<'PY'
from sklearn.datasets import load_iris
from sklearn.metrics import accuracy_score, confusion_matrix
from sklearn.model_selection import train_test_split
from sklearn.tree import DecisionTreeClassifier, export_text

donnees = load_iris(as_frame=True)  # 150 fleurs, 4 mesures, 3 espèces.
X = donnees.data
y = donnees.target
X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.25, stratify=y, random_state=42  # Test stratifié et reproductible.
)

arbre = DecisionTreeClassifier(
    criterion="gini", max_depth=3, min_samples_leaf=5, ccp_alpha=0.01, random_state=42
)
arbre.fit(X_train, y_train)
predictions = arbre.predict(X_test)

noms = [nom.replace(" (cm)", "") for nom in X.columns]  # Noms courts pour l'affichage.
print(export_text(arbre, feature_names=noms, class_names=list(donnees.target_names), decimals=2))
print("Exactitude :", round(accuracy_score(y_test, predictions), 3))
print("Matrice de confusion (lignes = vraies classes) :")
print(confusion_matrix(y_test, predictions))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'DecisionTreeClassifier construit l’arbre ; export_text l’affiche sous forme de texte ; les mesures servent à l’évaluation.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Charger Iris et réserver un test', 'explanation' => 'X contient les quatre mesures, y l’espèce. Un quart des fleurs est mis de côté ; stratify=y garde un tiers de chaque espèce dans chaque lot et random_state rend le tirage reproductible.', 'line_start' => 6, 'line_end' => 11],
                        ['title' => 'Paramétrer et entraîner l’arbre', 'explanation' => 'criterion choisit la mesure de pureté, max_depth limite le nombre de questions successives, min_samples_leaf impose au moins 5 fleurs par feuille et ccp_alpha élague les branches peu utiles. fit apprend sur l’entraînement seulement, predict classe les fleurs du test.', 'line_start' => 13, 'line_end' => 17],
                        ['title' => 'Afficher les règles', 'explanation' => 'Les noms de colonnes sont raccourcis pour la lisibilité. export_text écrit chaque test de l’arbre, indenté selon sa profondeur, et la classe prédite dans chaque feuille.', 'line_start' => 19, 'line_end' => 20],
                        ['title' => 'Évaluer sur le test', 'explanation' => 'L’exactitude donne la part de fleurs bien classées ; la matrice de confusion croise vraies classes (lignes) et classes prédites (colonnes).', 'line_start' => 21, 'line_end' => 23],
                    ],
                    'parameters' => [
                        ['name' => 'criterion', 'role' => 'Mesure de pureté utilisée pour choisir chaque question : "gini" ou "entropy".', 'effect_if_increased' => 'Pas d’ordre de grandeur : "entropy" pénalise un peu plus les nœuds mélangés, mais les deux critères donnent souvent des arbres proches.', 'starting_value' => '"gini"'],
                        ['name' => 'max_depth', 'role' => 'Nombre maximal de questions successives entre la racine et une feuille.', 'effect_if_increased' => 'L’arbre devient plus détaillé et plus fidèle à l’entraînement, avec un risque croissant de surapprentissage.', 'starting_value' => '3 à 5 pour un arbre lisible'],
                        ['name' => 'min_samples_leaf', 'role' => 'Nombre minimal d’observations dans chaque feuille.', 'effect_if_increased' => 'Empêche les feuilles construites sur très peu de cas ; l’arbre devient plus simple et plus stable.', 'starting_value' => '5'],
                        ['name' => 'ccp_alpha', 'role' => 'Coût de complexité de l’élagage : une branche est conservée seulement si elle améliore assez la pureté.', 'effect_if_increased' => 'Élague davantage ; une valeur trop grande réduit l’arbre à quelques feuilles, voire à la racine.', 'starting_value' => '0.0 (aucun élagage) puis 0.01, à régler par validation croisée'],
                        ['name' => 'random_state', 'role' => 'Graine du découpage et du départage entre questions de même qualité.', 'effect_if_increased' => 'Ne change pas la complexité ; une autre valeur peut donner un autre découpage, donc un autre arbre.', 'starting_value' => '42 pour reproduire l’exemple'],
                    ],
                ],
                [
                    'slug' => 'r-rpart',
                    'language' => 'r',
                    'libraries' => ['rpart'],
                    'target_versions' => ['R 4.5.2', 'rpart 4.1.24'],
                    'tested_versions' => ['R 4.5.2', 'rpart 4.1.24'],
                    'sample_output' => <<<'OUTPUT'
n= 111

node), split, n, loss, yval, (yprob)
      * denotes terminal node

1) root 111 74 setosa (0.333 0.333 0.333)
  2) Petal.Length< 2.45 37  0 setosa (1.000 0.000 0.000) *
  3) Petal.Length>=2.45 74 37 versicolor (0.000 0.500 0.500)
    6) Petal.Width< 1.75 37  1 versicolor (0.000 0.973 0.027) *
    7) Petal.Width>=1.75 37  1 virginica (0.000 0.027 0.973) *
Exactitude : 0.897
            Predit
Observe      setosa versicolor virginica
  setosa         13          0         0
  versicolor      0         13         0
  virginica       0          4         9
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(rpart))

set.seed(42) # Rendre le découpage reproductible.
indices_train <- unlist(lapply(split(seq_len(nrow(iris)), iris$Species), function(indices) {
  sample(indices, size = floor(0.75 * length(indices)))
}), use.names = FALSE)
entrainement <- iris[indices_train, ]
test <- iris[-indices_train, ]

arbre <- rpart(
  Species ~ ., data = entrainement, method = "class",
  parms = list(split = "gini"),
  control = rpart.control(maxdepth = 3, minbucket = 5, cp = 0.01)
)
print(arbre, digits = 3)

predictions <- predict(arbre, newdata = test, type = "class")
cat("Exactitude :", round(mean(predictions == test$Species), 3), "\n")
print(table(Observe = test$Species, Predit = predictions))
R,
                    'explanations' => [
                        ['title' => 'Charger rpart', 'explanation' => 'rpart (Recursive PARTitioning) implémente l’algorithme CART en R ; il est livré avec R.', 'line_start' => 1, 'line_end' => 1],
                        ['title' => 'Découper en restant stratifié', 'explanation' => 'Pour chaque espèce, 75 % des indices sont tirés pour l’entraînement ; le reste forme le test. set.seed fixe le tirage et la validation croisée interne de rpart.', 'line_start' => 3, 'line_end' => 8],
                        ['title' => 'Construire l’arbre', 'explanation' => 'method = "class" demande un arbre de classification ; parms choisit le critère de Gini ; rpart.control fixe la profondeur maximale, l’effectif minimal par feuille et le paramètre d’élagage cp.', 'line_start' => 10, 'line_end' => 14],
                        ['title' => 'Lire l’arbre', 'explanation' => 'print décrit chaque nœud avec sa règle, son effectif, ses erreurs et les proportions des classes ; digits = 3 limite le nombre de chiffres affichés.', 'line_start' => 15, 'line_end' => 15],
                        ['title' => 'Prédire et évaluer', 'explanation' => 'type = "class" renvoie la classe prédite plutôt que les probabilités. La moyenne des égalités donne l’exactitude, table la matrice de confusion.', 'line_start' => 17, 'line_end' => 19],
                    ],
                    'parameters' => [
                        ['name' => 'method', 'role' => 'Type d’arbre : "class" pour une cible qualitative, "anova" pour une cible numérique.', 'effect_if_increased' => 'Pas d’ordre : il faut choisir la valeur adaptée à la nature de la cible.', 'starting_value' => '"class"'],
                        ['name' => 'parms = list(split = …)', 'role' => 'Critère de pureté : "gini" ou "information" (entropie).', 'effect_if_increased' => 'Les deux critères donnent souvent des arbres proches ; "information" pénalise un peu plus les nœuds mélangés.', 'starting_value' => '"gini"'],
                        ['name' => 'maxdepth', 'role' => 'Profondeur maximale de l’arbre.', 'effect_if_increased' => 'Autorise plus de questions successives, donc plus de détail et de risque de surapprentissage.', 'starting_value' => '3 à 5'],
                        ['name' => 'minbucket', 'role' => 'Nombre minimal d’observations dans une feuille.', 'effect_if_increased' => 'Donne des feuilles plus grosses et un arbre plus simple.', 'starting_value' => '5'],
                        ['name' => 'cp', 'role' => 'Paramètre de complexité : une coupure n’est gardée que si elle améliore l’ajustement d’au moins cp.', 'effect_if_increased' => 'Élague davantage ; cp = 0 laisse l’arbre grandir au maximum.', 'starting_value' => '0.01 (valeur par défaut), à régler avec printcp'],
                        ['name' => 'digits', 'role' => 'Nombre de chiffres significatifs affichés par print.', 'effect_if_increased' => 'Affiche des seuils et proportions plus précis, au prix d’une sortie plus chargée.', 'starting_value' => '3'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'bagging',
            'title' => 'Bagging : agrégation de modèles bootstrap',
            'level' => 'intermediaire',
            'summary' => 'Entraîner de nombreux arbres sur des échantillons bootstrap et faire voter leurs prédictions pour réduire la variance.',
            'principle' => 'Le bagging (bootstrap aggregating, agrégation par bootstrap) part d’un constat : un arbre profond change beaucoup quand les données changent un peu, il a une forte variance. On tire donc de nombreux échantillons bootstrap : chaque échantillon a la même taille que l’entraînement et est tiré avec remise, si bien que certaines lignes apparaissent plusieurs fois et d’autres pas du tout. Un arbre est entraîné sur chaque échantillon, puis les arbres votent : la classe majoritaire devient la prédiction. Les erreurs individuelles se compensent en partie, ce qui stabilise le résultat. Environ un tiers des lignes n’est pas tiré pour un arbre donné : ces observations hors sac (out-of-bag, OOB) fournissent une estimation gratuite de la performance. La forêt aléatoire est un bagging auquel on ajoute un tirage aléatoire des variables à chaque coupure.',
            'when_to_use' => [
                'Un modèle seul, comme un arbre profond, est instable et vous voulez réduire sa variance.',
                'Vous voulez une estimation de performance hors sac sans sacrifier de données à une validation.',
                'Vous souhaitez comprendre l’étape intermédiaire entre l’arbre unique et la forêt aléatoire.',
            ],
            'when_to_avoid' => [
                'Le modèle de base est déjà stable et biaisé (régression linéaire, arbre très court) : le bagging n’apporte presque rien.',
                'Vous devez expliquer chaque prédiction par une règle simple : cent arbres ne se lisent plus.',
                'Quelques variables très fortes dominent : les arbres se ressemblent et une forêt aléatoire décorrélera mieux les votes.',
            ],
            'result_reading' => 'En Python, l’arbre seul atteint 0.895 sur le test et le bagging de 100 arbres 0.921 : une fleur de plus est bien classée sur 38. Le score hors sac (0.946) est calculé sur l’entraînement, chaque fleur n’étant jugée que par les arbres qui ne l’ont pas vue ; il est proche du score de test, ce qui confirme son intérêt. La matrice montre encore 1 versicolor prédite virginica et 2 virginica prédites versicolor. En R, l’arbre seul obtient 0.897 et le bagging 0.923 sur 39 fleurs ; l’erreur hors sac vaut 0.027, soit une exactitude hors sac d’environ 0.973. Il reste 3 virginica classées versicolor. Les découpages diffèrent entre Python et R, d’où des chiffres proches mais non identiques ; sur un test aussi petit, l’écart entre arbre et bagging (une fleur) est indicatif, pas décisif.',
            'report_sentence' => 'Le bagging de 100 arbres de décision obtient une exactitude de [0,921] sur le jeu de test stratifié, contre [0,895] pour un arbre seul ; le score hors sac ([0,946]) confirme cet ordre de grandeur.',
            'common_errors' => [
                'Utiliser des arbres courts et élagués comme modèle de base : le bagging réduit la variance, il ne corrige pas un modèle trop simple.',
                'Confondre le score hors sac (OOB) avec un score de test indépendant alors que des réglages ont été choisis en le regardant.',
                'Conclure à une amélioration nette à partir d’une différence d’une ou deux observations sur un petit jeu de test.',
                'Oublier de fixer la graine : les tirages bootstrap changent à chaque exécution.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => 'random-forest',
            'taxonomies' => ['domaine-machine-learning', 'objectif-classification', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn', 'outil-rpart'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
Exactitude arbre seul : 0.895
Exactitude bagging    : 0.921
Score hors sac (OOB)  : 0.946
Matrice de confusion du bagging :
[[12  0  0]
 [ 0 12  1]
 [ 0  2 11]]
OUTPUT,
                    'code' => <<<'PY'
from sklearn.datasets import load_iris
from sklearn.ensemble import BaggingClassifier
from sklearn.metrics import accuracy_score, confusion_matrix
from sklearn.model_selection import train_test_split
from sklearn.tree import DecisionTreeClassifier

donnees = load_iris(as_frame=True)
X_train, X_test, y_train, y_test = train_test_split(
    donnees.data, donnees.target, test_size=0.25, stratify=donnees.target, random_state=42
)

arbre_seul = DecisionTreeClassifier(random_state=42).fit(X_train, y_train)  # Référence.
bagging = BaggingClassifier(
    estimator=DecisionTreeClassifier(),  # Arbres profonds, non élagués.
    n_estimators=100, max_samples=1.0, bootstrap=True,
    oob_score=True, random_state=42, n_jobs=1,
)
bagging.fit(X_train, y_train)
predictions = bagging.predict(X_test)

print("Exactitude arbre seul :", round(accuracy_score(y_test, arbre_seul.predict(X_test)), 3))
print("Exactitude bagging    :", round(accuracy_score(y_test, predictions), 3))
print("Score hors sac (OOB)  :", round(bagging.oob_score_, 3))
print("Matrice de confusion du bagging :")
print(confusion_matrix(y_test, predictions))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'BaggingClassifier agrège des modèles de base ; DecisionTreeClassifier fournit ces modèles et sert aussi de référence.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Séparer entraînement et test', 'explanation' => 'Un quart des fleurs est réservé au test, en gardant la proportion de chaque espèce (stratify) et un tirage reproductible (random_state).', 'line_start' => 7, 'line_end' => 10],
                        ['title' => 'Entraîner un arbre seul', 'explanation' => 'Un arbre profond, sans limite de taille, sert de point de comparaison : c’est exactement le modèle instable que le bagging veut stabiliser.', 'line_start' => 12, 'line_end' => 12],
                        ['title' => 'Construire le bagging', 'explanation' => '100 arbres sont entraînés, chacun sur un échantillon bootstrap de même taille que l’entraînement. oob_score=True calcule la performance sur les fleurs hors sac. Les prédictions finales sont un vote des arbres.', 'line_start' => 13, 'line_end' => 19],
                        ['title' => 'Comparer et évaluer', 'explanation' => 'Les deux exactitudes de test sont affichées côte à côte, puis le score hors sac et la matrice de confusion du bagging.', 'line_start' => 21, 'line_end' => 25],
                    ],
                    'parameters' => [
                        ['name' => 'estimator', 'role' => 'Modèle de base répliqué sur chaque échantillon bootstrap.', 'effect_if_increased' => 'Un modèle de base plus complexe (arbre profond) profite davantage du bagging, car sa variance est plus forte.', 'starting_value' => 'DecisionTreeClassifier()'],
                        ['name' => 'n_estimators', 'role' => 'Nombre de modèles agrégés.', 'effect_if_increased' => 'Stabilise le vote ; au-delà de quelques centaines, le gain devient faible et le calcul plus long.', 'starting_value' => '100'],
                        ['name' => 'max_samples', 'role' => 'Taille de chaque échantillon, en proportion de l’entraînement.', 'effect_if_increased' => 'Des échantillons plus grands rendent les arbres plus semblables entre eux.', 'starting_value' => '1.0'],
                        ['name' => 'bootstrap', 'role' => 'Tirage avec remise (True) ou sans remise (False).', 'effect_if_increased' => 'True est le bagging classique ; False avec max_samples < 1 donne le « pasting ».', 'starting_value' => 'True'],
                        ['name' => 'oob_score', 'role' => 'Calcule l’exactitude sur les observations hors sac.', 'effect_if_increased' => 'True ajoute un petit calcul et fournit une estimation sans jeu de validation séparé.', 'starting_value' => 'True'],
                        ['name' => 'n_jobs / random_state', 'role' => 'Nombre de cœurs utilisés et graine des tirages bootstrap.', 'effect_if_increased' => 'Plus de cœurs accélère le calcul ; une autre graine produit d’autres échantillons.', 'starting_value' => 'n_jobs=1, random_state=42'],
                    ],
                ],
                [
                    'slug' => 'r-ipred',
                    'language' => 'r',
                    'libraries' => ['ipred', 'rpart'],
                    'target_versions' => ['R 4.5.2', 'ipred 0.9-15', 'rpart 4.1.24'],
                    'tested_versions' => ['R 4.5.2', 'ipred 0.9-15', 'rpart 4.1.24'],
                    'sample_output' => <<<'OUTPUT'
Exactitude arbre seul : 0.897
Exactitude bagging    : 0.923
Erreur hors sac (OOB) : 0.027
            Predit
Observe      setosa versicolor virginica
  setosa         13          0         0
  versicolor      0         13         0
  virginica       0          3        10
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(ipred))
suppressPackageStartupMessages(library(rpart))

set.seed(42) # Rendre le découpage et les tirages bootstrap reproductibles.
indices_train <- unlist(lapply(split(seq_len(nrow(iris)), iris$Species), function(indices) {
  sample(indices, size = floor(0.75 * length(indices)))
}), use.names = FALSE)
entrainement <- iris[indices_train, ]
test <- iris[-indices_train, ]

arbre_seul <- rpart(Species ~ ., data = entrainement, method = "class") # Référence.
modele <- bagging(
  Species ~ ., data = entrainement, nbagg = 100, coob = TRUE,
  control = rpart.control(cp = 0, minsplit = 2, xval = 0) # Arbres profonds.
)
predictions <- predict(modele, newdata = test)

precision_arbre <- mean(predict(arbre_seul, test, type = "class") == test$Species)
cat("Exactitude arbre seul :", round(precision_arbre, 3), "\n")
cat("Exactitude bagging    :", round(mean(predictions == test$Species), 3), "\n")
cat("Erreur hors sac (OOB) :", round(modele$err, 3), "\n")
print(table(Observe = test$Species, Predit = predictions))
R,
                    'explanations' => [
                        ['title' => 'Charger les packages', 'explanation' => 'ipred fournit la fonction bagging, qui agrège des arbres rpart ; rpart sert aussi pour l’arbre de référence et pour rpart.control.', 'line_start' => 1, 'line_end' => 2],
                        ['title' => 'Découper de façon stratifiée', 'explanation' => '75 % des fleurs de chaque espèce vont à l’entraînement. set.seed fixe à la fois ce tirage et les échantillons bootstrap qui suivent.', 'line_start' => 4, 'line_end' => 9],
                        ['title' => 'Arbre seul de référence', 'explanation' => 'Un arbre rpart avec ses réglages par défaut sert de point de comparaison.', 'line_start' => 11, 'line_end' => 11],
                        ['title' => 'Bagging de 100 arbres', 'explanation' => 'nbagg fixe le nombre d’échantillons bootstrap et d’arbres ; coob = TRUE calcule l’erreur hors sac. rpart.control laisse pousser des arbres profonds, sans élagage ni validation croisée interne.', 'line_start' => 12, 'line_end' => 16],
                        ['title' => 'Comparer et évaluer', 'explanation' => 'Les exactitudes de l’arbre seul et du bagging sont calculées sur le même test ; modele$err contient l’erreur hors sac et table la matrice de confusion.', 'line_start' => 18, 'line_end' => 22],
                    ],
                    'parameters' => [
                        ['name' => 'nbagg', 'role' => 'Nombre d’échantillons bootstrap, donc d’arbres agrégés.', 'effect_if_increased' => 'Stabilise le vote, avec un temps de calcul proportionnel.', 'starting_value' => '100'],
                        ['name' => 'coob', 'role' => 'Calcule l’erreur hors sac (out-of-bag).', 'effect_if_increased' => 'TRUE fournit une estimation de l’erreur sans jeu de validation séparé.', 'starting_value' => 'TRUE'],
                        ['name' => 'cp', 'role' => 'Paramètre d’élagage de chaque arbre agrégé.', 'effect_if_increased' => 'Un cp plus grand donne des arbres plus courts, moins variables, sur lesquels le bagging apporte moins.', 'starting_value' => '0 (arbres non élagués)'],
                        ['name' => 'minsplit', 'role' => 'Effectif minimal d’un nœud pour tenter une coupure.', 'effect_if_increased' => 'Limite la croissance des arbres ; 2 les laisse aller jusqu’au bout.', 'starting_value' => '2'],
                        ['name' => 'xval', 'role' => 'Nombre de plis de validation croisée interne de rpart.', 'effect_if_increased' => 'Inutile ici : 0 évite des calculs que le bagging n’exploite pas.', 'starting_value' => '0'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'gradient-boosting',
            'title' => 'Gradient boosting (boosting de gradient)',
            'level' => 'intermediaire',
            'summary' => 'Ajouter des petits arbres les uns après les autres, chacun corrigeant les erreurs laissées par les précédents.',
            'principle' => 'Le boosting construit un modèle par étapes : au lieu d’entraîner des arbres indépendants et de les faire voter, il ajoute un petit arbre à la fois. Chaque nouvel arbre est entraîné sur les erreurs restantes du modèle courant ; plus précisément, il suit le gradient (la direction de plus forte baisse) de la fonction de perte, par exemple la log loss en classification. Sa contribution est multipliée par un taux d’apprentissage (learning rate) inférieur à 1, pour avancer à petits pas. Les arbres sont volontairement courts (profondeur 2 à 5) : seuls, ils sont faibles, mais leur somme devient très précise. Le nombre d’arbres et le taux d’apprentissage se règlent ensemble : un petit taux demande plus d’arbres. Tirer une partie des lignes pour chaque arbre (subsample) ajoute un peu de hasard et limite le surapprentissage.',
            'when_to_use' => [
                'Vous travaillez sur des données tabulaires et cherchez l’un des modèles les plus performants en pratique.',
                'Les relations sont non linéaires avec des interactions entre variables.',
                'Vous pouvez consacrer du temps au réglage des hyperparamètres par validation croisée.',
            ],
            'when_to_avoid' => [
                'Les données sont très bruitées ou très petites : le boosting peut finir par apprendre le bruit.',
                'Vous avez besoin d’un modèle explicable par quelques règles ou coefficients.',
                'Le temps d’entraînement est critique sur de gros volumes : préférez alors XGBoost, LightGBM ou HistGradientBoostingClassifier.',
            ],
            'result_reading' => 'La cible est binaire : 1 pour virginica, 0 pour les deux autres espèces. En Python, l’exactitude de test passe de 0.921 après 10 arbres à 0.947 après 50, puis reste à 0.947 après 200 : au-delà d’une cinquantaine d’arbres, les ajouts n’améliorent plus le test. La matrice montre les 25 fleurs « autres » toutes bien classées et 2 virginica sur 13 manquées. En R, gbm donne 0.895 après 10 et 50 arbres, puis 0.921 après 200 ; 3 virginica sont manquées. Avec un taux d’apprentissage de 0,05, les premiers arbres déplacent peu les probabilités, ce qui explique la progression lente. Les découpages et les générateurs aléatoires diffèrent entre Python et R, d’où des chiffres proches mais non identiques. Regarder le test à plusieurs étapes sert ici d’illustration ; pour choisir le nombre d’arbres, utilisez une validation ou un arrêt précoce, jamais le test.',
            'report_sentence' => 'Un modèle de gradient boosting (200 arbres de profondeur 2, taux d’apprentissage 0,05, sous-échantillonnage 0,8) obtient une exactitude de [0,947] sur le jeu de test stratifié pour distinguer virginica des autres espèces.',
            'common_errors' => [
                'Augmenter le taux d’apprentissage pour aller plus vite sans réduire le nombre d’arbres : le modèle surapprend.',
                'Choisir le nombre d’arbres en regardant le score de test au lieu d’une validation ou d’un arrêt précoce.',
                'Utiliser des arbres profonds comme en forêt aléatoire : en boosting, des arbres courts suffisent et généralisent mieux.',
                'Comparer des modèles de boosting entraînés avec des graines ou des découpages différents sans le signaler.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => 'boosting',
            'taxonomies' => ['domaine-machine-learning', 'objectif-classification', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn', 'outil-gbm'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
 10 arbres : exactitude = 0.921
 50 arbres : exactitude = 0.947
200 arbres : exactitude = 0.947
Matrice de confusion (200 arbres) :
[[25  0]
 [ 2 11]]
OUTPUT,
                    'code' => <<<'PY'
from sklearn.datasets import load_iris
from sklearn.ensemble import GradientBoostingClassifier
from sklearn.metrics import accuracy_score, confusion_matrix
from sklearn.model_selection import train_test_split

donnees = load_iris(as_frame=True)
X = donnees.data
y = (donnees.target == 2).astype(int)  # 1 = virginica, 0 = autres espèces.
X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.25, stratify=y, random_state=42
)

modele = GradientBoostingClassifier(
    n_estimators=200, learning_rate=0.05, max_depth=2,  # Petits arbres ajoutés un à un.
    subsample=0.8, random_state=42,
)
modele.fit(X_train, y_train)

# Exactitude sur le test après 10, 50 et 200 arbres.
for nombre, predictions in enumerate(modele.staged_predict(X_test), start=1):
    if nombre in (10, 50, 200):
        print(f"{nombre:>3} arbres : exactitude = {accuracy_score(y_test, predictions):.3f}")

print("Matrice de confusion (200 arbres) :")
print(confusion_matrix(y_test, modele.predict(X_test)))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'GradientBoostingClassifier implémente le boosting de gradient de scikit-learn ; les mesures et le découpage viennent des modules habituels.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Créer une cible binaire et découper', 'explanation' => 'La cible vaut 1 pour virginica et 0 sinon. Un quart des fleurs est réservé au test, avec stratification et graine fixe.', 'line_start' => 6, 'line_end' => 11],
                        ['title' => 'Paramétrer et entraîner', 'explanation' => '200 arbres de profondeur 2 sont ajoutés un à un ; chacun ne compte que pour 5 % (learning_rate) et apprend sur 80 % des lignes tirées au hasard (subsample).', 'line_start' => 13, 'line_end' => 17],
                        ['title' => 'Suivre la progression', 'explanation' => 'staged_predict renvoie les prédictions après chaque arbre ajouté. On affiche l’exactitude après 10, 50 et 200 arbres pour voir l’effet de l’ajout successif.', 'line_start' => 19, 'line_end' => 22],
                        ['title' => 'Matrice de confusion finale', 'explanation' => 'predict utilise les 200 arbres ; la matrice croise vraies classes (lignes) et prédictions (colonnes).', 'line_start' => 24, 'line_end' => 25],
                    ],
                    'parameters' => [
                        ['name' => 'n_estimators', 'role' => 'Nombre d’arbres ajoutés successivement.', 'effect_if_increased' => 'Améliore l’ajustement jusqu’à un plateau, puis peut mener au surapprentissage.', 'starting_value' => '100 à 300'],
                        ['name' => 'learning_rate', 'role' => 'Poids de chaque nouvel arbre dans la somme.', 'effect_if_increased' => 'Apprend plus vite avec moins d’arbres, mais de façon plus brutale et plus sujette au surapprentissage.', 'starting_value' => '0.05 à 0.1'],
                        ['name' => 'max_depth', 'role' => 'Profondeur de chaque petit arbre, donc ordre des interactions captées.', 'effect_if_increased' => 'Capte des interactions plus complexes, avec plus de risque de surapprentissage.', 'starting_value' => '2 ou 3'],
                        ['name' => 'subsample', 'role' => 'Part des lignes tirées au hasard pour entraîner chaque arbre.', 'effect_if_increased' => '1.0 utilise toutes les lignes ; une valeur plus faible ajoute du hasard qui régularise le modèle.', 'starting_value' => '0.8'],
                        ['name' => 'random_state', 'role' => 'Graine du sous-échantillonnage et des départages.', 'effect_if_increased' => 'Une autre valeur produit un autre tirage, sans changer la complexité.', 'starting_value' => '42'],
                    ],
                ],
                [
                    'slug' => 'r-gbm',
                    'language' => 'r',
                    'libraries' => ['gbm'],
                    'target_versions' => ['R 4.5.2', 'gbm 2.3.1'],
                    'tested_versions' => ['R 4.5.2', 'gbm 2.3.1'],
                    'sample_output' => <<<'OUTPUT'
 10 arbres : exactitude = 0.895
 50 arbres : exactitude = 0.895
200 arbres : exactitude = 0.921
       Predit
Observe  0  1
      0 25  0
      1  3 10
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(gbm))

donnees <- iris
donnees$virginica <- as.integer(donnees$Species == "virginica") # 1 = virginica.
donnees$Species <- NULL

set.seed(42) # Découpage et sous-échantillonnage reproductibles.
indices_train <- unlist(lapply(split(seq_len(nrow(donnees)), donnees$virginica), function(indices) {
  sample(indices, size = floor(0.75 * length(indices)))
}), use.names = FALSE)
entrainement <- donnees[indices_train, ]
test <- donnees[-indices_train, ]

modele <- gbm(
  virginica ~ ., data = entrainement, distribution = "bernoulli",
  n.trees = 200, shrinkage = 0.05, interaction.depth = 2,
  bag.fraction = 0.8, n.minobsinnode = 5
)

# Probabilités après 10, 50 et 200 arbres, puis seuil de 0,5.
probabilites <- predict(modele, newdata = test, n.trees = c(10, 50, 200), type = "response")
for (j in 1:3) {
  exactitude <- mean(as.integer(probabilites[, j] >= 0.5) == test$virginica)
  cat(sprintf("%3d arbres : exactitude = %.3f\n", c(10, 50, 200)[j], exactitude))
}
print(table(Observe = test$virginica, Predit = as.integer(probabilites[, 3] >= 0.5)))
R,
                    'explanations' => [
                        ['title' => 'Charger gbm', 'explanation' => 'gbm (Generalized Boosted Models) est l’implémentation classique du boosting de gradient en R.', 'line_start' => 1, 'line_end' => 1],
                        ['title' => 'Préparer une cible 0/1', 'explanation' => 'La distribution "bernoulli" attend une cible numérique 0/1 : virginica vaut 1. La colonne Species est retirée pour ne pas servir de prédicteur.', 'line_start' => 3, 'line_end' => 5],
                        ['title' => 'Découper de façon stratifiée', 'explanation' => 'Le tirage se fait séparément dans chaque classe (0 et 1) ; set.seed fixe ce tirage et le sous-échantillonnage interne de gbm.', 'line_start' => 7, 'line_end' => 12],
                        ['title' => 'Entraîner le boosting', 'explanation' => '200 arbres de profondeur 2 sont ajoutés avec un pas de 0,05 ; chaque arbre utilise 80 % des lignes et chaque feuille au moins 5 observations.', 'line_start' => 14, 'line_end' => 18],
                        ['title' => 'Évaluer après 10, 50 et 200 arbres', 'explanation' => 'predict accepte plusieurs valeurs de n.trees et renvoie une colonne de probabilités par valeur. Le seuil 0,5 transforme ces probabilités en classes, puis la dernière colonne alimente la matrice de confusion.', 'line_start' => 20, 'line_end' => 26],
                    ],
                    'parameters' => [
                        ['name' => 'distribution', 'role' => 'Fonction de perte optimisée : "bernoulli" pour une cible binaire, "gaussian" pour une cible numérique.', 'effect_if_increased' => 'Pas d’ordre : choisissez la perte adaptée à la cible.', 'starting_value' => '"bernoulli"'],
                        ['name' => 'n.trees', 'role' => 'Nombre d’arbres ajoutés.', 'effect_if_increased' => 'Améliore l’ajustement jusqu’à un plateau, puis risque de surapprentissage.', 'starting_value' => '100 à 1000 selon shrinkage'],
                        ['name' => 'shrinkage', 'role' => 'Taux d’apprentissage : poids de chaque nouvel arbre.', 'effect_if_increased' => 'Apprend plus vite mais plus brutalement ; un petit pas demande plus d’arbres.', 'starting_value' => '0.05'],
                        ['name' => 'interaction.depth', 'role' => 'Profondeur de chaque arbre.', 'effect_if_increased' => 'Capte des interactions plus complexes entre variables.', 'starting_value' => '2 ou 3'],
                        ['name' => 'bag.fraction', 'role' => 'Part des lignes tirées pour chaque arbre.', 'effect_if_increased' => '1 supprime le hasard ; une valeur plus faible régularise davantage.', 'starting_value' => '0.5 à 0.8'],
                        ['name' => 'n.minobsinnode', 'role' => 'Nombre minimal d’observations dans une feuille.', 'effect_if_increased' => 'Donne des arbres plus prudents ; la valeur par défaut (10) est trop forte pour un très petit jeu.', 'starting_value' => '5 sur Iris'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'xgboost',
            'title' => 'XGBoost : boosting régularisé et arrêt précoce',
            'level' => 'avance',
            'summary' => 'Entraîner un boosting de gradient rapide et régularisé, en arrêtant l’ajout d’arbres quand la validation ne s’améliore plus.',
            'principle' => 'XGBoost (eXtreme Gradient Boosting) applique le principe du boosting de gradient, avec trois ajouts importants. D’abord, sa fonction objectif contient une régularisation : lambda (L2) et alpha (L1) pénalisent les valeurs extrêmes des feuilles, ce qui rend chaque arbre plus prudent. Ensuite, il tire au hasard une partie des lignes (subsample) et des colonnes (colsample_bytree) pour chaque arbre. Enfin, il propose l’early stopping (arrêt précoce) : on suit une mesure d’erreur sur un jeu de validation, et l’entraînement s’arrête si elle ne s’améliore plus pendant un nombre donné d’arbres. Le modèle garde alors le meilleur nombre d’arbres. Ce jeu de validation doit être distinct du jeu de test, sinon l’évaluation finale serait optimiste. Les paramètres clés sont le taux d’apprentissage, la profondeur des arbres, la régularisation et la patience de l’arrêt précoce.',
            'when_to_use' => [
                'Vous voulez un modèle très performant sur des données tabulaires de taille moyenne à grande.',
                'Vous avez besoin de contrôler finement le surapprentissage (régularisation, sous-échantillonnage, arrêt précoce).',
                'Vous pouvez réserver un jeu de validation ou faire une validation croisée pour régler les hyperparamètres.',
            ],
            'when_to_avoid' => [
                'Le jeu est très petit (quelques dizaines de lignes) : l’arrêt précoce devient instable et un modèle simple suffit.',
                'Vous devez fournir des coefficients interprétables ou une règle de décision courte.',
                'Vous n’avez pas le temps de régler plusieurs hyperparamètres : un réglage par défaut mal adapté peut décevoir.',
            ],
            'result_reading' => 'En Python, le jeu Breast Cancer (569 tumeurs, 30 mesures, 1 = bénigne) est découpé en entraînement, validation (pour l’arrêt précoce) et test (143 tumeurs). XGBoost a construit 239 arbres et en retient 219 : la log loss de validation (0.0464) n’a plus baissé pendant les 20 arbres suivants. Sur le test, l’exactitude vaut 0.965 ; la matrice montre 3 tumeurs malignes classées bénignes (faux négatifs, les plus graves ici) et 2 bénignes classées malignes. R ne fournit pas ce jeu de données sans téléchargement : la variante R utilise donc Iris en version binaire (virginica contre les autres), un jeu intégré de même nature (mesures numériques, cible 0/1). Elle construit 120 arbres, en retient 100 et obtient 0.892 sur 37 fleurs de test, avec 2 erreurs dans chaque sens. Les données et les découpages diffèrent : ne comparez pas les chiffres Python et R entre eux, mais la logique de lecture, identique.',
            'report_sentence' => 'Un modèle XGBoost (profondeur 3, taux d’apprentissage 0,1, sous-échantillonnage 0,8, arrêt précoce après 20 arbres sans progrès, [219] arbres retenus) atteint une exactitude de [0,965] sur le jeu de test stratifié ; [3] tumeurs malignes sont classées à tort comme bénignes.',
            'common_errors' => [
                'Utiliser le jeu de test comme jeu de validation pour l’arrêt précoce : la performance annoncée devient optimiste.',
                'Laisser n_estimators à une petite valeur avec un faible taux d’apprentissage : l’arrêt précoce ne se déclenche jamais et le modèle reste sous-ajusté.',
                'Confondre best_iteration (compté à partir de 0) et le nombre d’arbres retenus (best_iteration + 1).',
                'Régler tous les paramètres en même temps sans méthode : commencez par le taux d’apprentissage et la profondeur, puis la régularisation.',
                'Oublier de fixer nthread / n_jobs et la graine lorsqu’on veut des résultats strictement reproductibles.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => 'boosting',
            'taxonomies' => ['domaine-machine-learning', 'objectif-classification', 'etape-entrainer', 'etape-evaluer', 'outil-xgboost', 'outil-scikit-learn'],
            'variants' => [
                [
                    'slug' => 'python-xgboost',
                    'language' => 'python',
                    'libraries' => ['xgboost', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'xgboost 3.3.0', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'xgboost 3.3.0', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
Arbres construits : 239 - arbres retenus : 219
Log loss de validation : 0.0464
Exactitude test : 0.965
Matrice de confusion (0 = maligne, 1 = bénigne) :
[[50  3]
 [ 2 88]]
OUTPUT,
                    'code' => <<<'PY'
from sklearn.datasets import load_breast_cancer
from sklearn.metrics import accuracy_score, confusion_matrix
from sklearn.model_selection import train_test_split
from xgboost import XGBClassifier

X, y = load_breast_cancer(return_X_y=True)  # 569 tumeurs, 30 mesures ; 1 = bénigne.
X_temp, X_test, y_temp, y_test = train_test_split(X, y, test_size=0.25, stratify=y, random_state=42)
X_train, X_valid, y_train, y_valid = train_test_split(  # Validation pour l'arrêt précoce.
    X_temp, y_temp, test_size=0.2, stratify=y_temp, random_state=42
)

modele = XGBClassifier(
    n_estimators=500, learning_rate=0.1, max_depth=3,
    subsample=0.8, colsample_bytree=0.8, reg_lambda=1.0, reg_alpha=0.0,
    early_stopping_rounds=20, eval_metric="logloss",
    random_state=42, n_jobs=1,
)
modele.fit(X_train, y_train, eval_set=[(X_valid, y_valid)], verbose=False)
predictions = modele.predict(X_test)  # Utilise automatiquement le meilleur nombre d'arbres.

arbres = modele.best_iteration + 1  # best_iteration compte à partir de 0.
print("Arbres construits :", modele.get_booster().num_boosted_rounds(), "- arbres retenus :", arbres)
print("Log loss de validation :", round(modele.best_score, 4))
print("Exactitude test :", round(accuracy_score(y_test, predictions), 3))
print("Matrice de confusion (0 = maligne, 1 = bénigne) :")
print(confusion_matrix(y_test, predictions))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'XGBClassifier est l’interface de XGBoost compatible avec scikit-learn ; scikit-learn fournit les données, le découpage et les mesures.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Trois lots : entraînement, validation, test', 'explanation' => 'Un quart des tumeurs est réservé au test. Le reste est redécoupé : 20 % servent de validation pour l’arrêt précoce, le reste à l’entraînement. Chaque découpage est stratifié.', 'line_start' => 6, 'line_end' => 10],
                        ['title' => 'Régler le modèle', 'explanation' => 'Jusqu’à 500 arbres de profondeur 3, avec un pas de 0,1. subsample et colsample_bytree tirent 80 % des lignes et des colonnes par arbre ; reg_lambda et reg_alpha régularisent les feuilles ; early_stopping_rounds fixe la patience de l’arrêt précoce.', 'line_start' => 12, 'line_end' => 17],
                        ['title' => 'Entraîner avec arrêt précoce', 'explanation' => 'eval_set désigne le jeu de validation suivi pendant l’entraînement ; verbose=False masque le journal. predict utilise automatiquement le meilleur nombre d’arbres.', 'line_start' => 18, 'line_end' => 19],
                        ['title' => 'Lire les résultats', 'explanation' => 'best_iteration est compté à partir de 0, d’où le +1. best_score donne la log loss de validation au meilleur arbre ; l’exactitude et la matrice de confusion portent sur le test.', 'line_start' => 21, 'line_end' => 26],
                    ],
                    'parameters' => [
                        ['name' => 'n_estimators', 'role' => 'Nombre maximal d’arbres ; l’arrêt précoce peut s’arrêter avant.', 'effect_if_increased' => 'Laisse plus de marge à l’arrêt précoce ; sans arrêt précoce, augmente le risque de surapprentissage.', 'starting_value' => '500 avec arrêt précoce'],
                        ['name' => 'learning_rate', 'role' => 'Poids de chaque nouvel arbre.', 'effect_if_increased' => 'Moins d’arbres nécessaires, mais un apprentissage plus brutal et souvent moins précis.', 'starting_value' => '0.05 à 0.1'],
                        ['name' => 'max_depth', 'role' => 'Profondeur maximale de chaque arbre.', 'effect_if_increased' => 'Capte des interactions plus complexes, avec plus de risque de surapprentissage.', 'starting_value' => '3 à 6'],
                        ['name' => 'subsample / colsample_bytree', 'role' => 'Part des lignes et des colonnes tirées pour chaque arbre.', 'effect_if_increased' => '1.0 supprime ce hasard ; des valeurs plus faibles régularisent et accélèrent.', 'starting_value' => '0.8'],
                        ['name' => 'reg_lambda / reg_alpha', 'role' => 'Pénalités L2 et L1 sur les valeurs des feuilles.', 'effect_if_increased' => 'Rendent les arbres plus prudents ; trop fortes, elles sous-ajustent le modèle.', 'starting_value' => 'reg_lambda=1.0, reg_alpha=0.0'],
                        ['name' => 'early_stopping_rounds / eval_metric', 'role' => 'Nombre d’arbres sans amélioration de la mesure de validation avant l’arrêt, et mesure suivie.', 'effect_if_increased' => 'Une patience plus grande tolère des plateaux mais construit plus d’arbres inutiles.', 'starting_value' => '20 avec "logloss" ; n_jobs=1 et random_state=42 pour reproduire'],
                    ],
                ],
                [
                    'slug' => 'r-xgboost',
                    'language' => 'r',
                    'libraries' => ['xgboost'],
                    'target_versions' => ['R 4.5.2', 'xgboost 3.2.1.1'],
                    'tested_versions' => ['R 4.5.2', 'xgboost 3.2.1.1'],
                    'sample_output' => <<<'OUTPUT'
Arbres construits : 120 - arbres retenus : 100
Exactitude test : 0.892
       Predit
Observe  0  1
      0 23  2
      1  2 10
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(xgboost))

X <- as.matrix(iris[, 1:4])
y <- as.integer(iris$Species == "virginica") # 1 = virginica, 0 = autres espèces.

set.seed(42) # Découpage stratifié : 60 % entraînement, 15 % validation, 25 % test.
lot <- character(nrow(X))
for (indices in split(seq_len(nrow(X)), y)) {
  tailles <- round(c(0.6, 0.15) * length(indices)) # Entraînement, validation.
  lot[sample(indices)] <- rep(c("train", "valid", "test"), c(tailles, length(indices) - sum(tailles)))
}
d_train <- xgb.DMatrix(X[lot == "train", ], label = y[lot == "train"], nthread = 1)
d_valid <- xgb.DMatrix(X[lot == "valid", ], label = y[lot == "valid"], nthread = 1)

parametres <- list(
  objective = "binary:logistic", eval_metric = "logloss", nthread = 1, seed = 42,
  learning_rate = 0.1, max_depth = 3, subsample = 0.8, colsample_bytree = 0.8,
  lambda = 1, alpha = 0
)
modele <- xgb.train(
  params = parametres, data = d_train, nrounds = 500,
  evals = list(validation = d_valid), early_stopping_rounds = 20, verbose = 0
)
probabilites <- predict(modele, X[lot == "test", ]) # Meilleure itération utilisée.
predictions <- as.integer(probabilites >= 0.5)

arbres <- as.integer(xgb.attr(modele, "best_iteration")) + 1 # Attribut compté à partir de 0.
cat("Arbres construits :", xgb.get.num.boosted.rounds(modele), "- arbres retenus :", arbres, "\n")
cat("Exactitude test :", round(mean(predictions == y[lot == "test"]), 3), "\n")
print(table(Observe = y[lot == "test"], Predit = predictions))
R,
                    'explanations' => [
                        ['title' => 'Charger xgboost et préparer les données', 'explanation' => 'XGBoost attend une matrice numérique. Iris sert ici en version binaire (1 = virginica) car R n’intègre pas le jeu Breast Cancer utilisé en Python.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Découper en trois lots et créer les DMatrix', 'explanation' => 'Dans chaque classe, les indices sont mélangés puis répartis en 60 % entraînement, 15 % validation et le reste en test. xgb.DMatrix est le format de données optimisé de XGBoost ; nthread = 1 garantit la reproductibilité.', 'line_start' => 6, 'line_end' => 13],
                        ['title' => 'Définir les paramètres', 'explanation' => 'objective choisit la perte logistique binaire et eval_metric la mesure suivie. Les autres paramètres règlent le pas, la profondeur, le sous-échantillonnage et la régularisation ; seed fixe le hasard interne.', 'line_start' => 15, 'line_end' => 19],
                        ['title' => 'Entraîner avec arrêt précoce', 'explanation' => 'xgb.train ajoute jusqu’à 500 arbres en suivant la log loss sur evals ; il s’arrête après 20 arbres sans progrès. predict utilise par défaut le meilleur nombre d’arbres ; le seuil 0,5 donne les classes.', 'line_start' => 20, 'line_end' => 25],
                        ['title' => 'Lire les résultats', 'explanation' => 'L’attribut best_iteration est compté à partir de 0 : on ajoute 1 pour obtenir le nombre d’arbres retenus. xgb.get.num.boosted.rounds donne le nombre d’arbres réellement construits.', 'line_start' => 27, 'line_end' => 30],
                    ],
                    'parameters' => [
                        ['name' => 'nrounds', 'role' => 'Nombre maximal d’arbres.', 'effect_if_increased' => 'Laisse plus de marge à l’arrêt précoce, qui coupera de toute façon.', 'starting_value' => '500 avec arrêt précoce'],
                        ['name' => 'learning_rate', 'role' => 'Poids de chaque nouvel arbre (alias eta).', 'effect_if_increased' => 'Moins d’arbres nécessaires mais un apprentissage plus brutal.', 'starting_value' => '0.05 à 0.1'],
                        ['name' => 'max_depth', 'role' => 'Profondeur maximale de chaque arbre.', 'effect_if_increased' => 'Plus d’interactions captées, plus de risque de surapprentissage.', 'starting_value' => '3'],
                        ['name' => 'subsample / colsample_bytree', 'role' => 'Part des lignes et des colonnes tirées pour chaque arbre.', 'effect_if_increased' => 'Des valeurs proches de 1 suppriment l’effet régularisant du hasard.', 'starting_value' => '0.8'],
                        ['name' => 'lambda / alpha', 'role' => 'Pénalités L2 et L1 sur les valeurs des feuilles.', 'effect_if_increased' => 'Arbres plus prudents ; trop fortes, elles sous-ajustent.', 'starting_value' => 'lambda = 1, alpha = 0'],
                        ['name' => 'early_stopping_rounds / nthread / seed', 'role' => 'Patience de l’arrêt précoce, nombre de cœurs et graine interne.', 'effect_if_increased' => 'Une patience plus grande tolère des plateaux ; plus de cœurs accélère mais peut rompre la reproductibilité exacte.', 'starting_value' => '20, nthread = 1, seed = 42'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'lightgbm',
            'title' => 'LightGBM : boosting rapide par croissance feuille à feuille',
            'level' => 'avance',
            'summary' => 'Entraîner un boosting de gradient très rapide dont les arbres grandissent feuille par feuille, contrôlés par num_leaves.',
            'principle' => 'LightGBM (Light Gradient Boosting Machine) est une implémentation du boosting de gradient conçue pour la rapidité. Il regroupe d’abord les valeurs de chaque variable en intervalles (histogrammes), ce qui accélère fortement la recherche des seuils. Surtout, ses arbres poussent feuille par feuille (leaf-wise) : à chaque étape, il découpe la feuille qui réduit le plus l’erreur, où qu’elle soit, au lieu de compléter tout un niveau comme XGBoost par défaut (level-wise). Les arbres sont donc asymétriques, plus efficaces à taille égale, mais peuvent devenir très profonds d’un côté. Le paramètre principal est num_leaves, le nombre maximal de feuilles par arbre ; min_child_samples (min_data_in_leaf en R) empêche les feuilles trop petites. Le reste ressemble à XGBoost : taux d’apprentissage, sous-échantillonnage, régularisation et arrêt précoce sur un jeu de validation.',
            'when_to_use' => [
                'Vous avez beaucoup de lignes ou de variables et le temps d’entraînement compte.',
                'Vous voulez un boosting performant avec un réglage centré sur num_leaves et le taux d’apprentissage.',
                'Vous disposez d’un jeu de validation pour l’arrêt précoce ou d’une validation croisée.',
            ],
            'when_to_avoid' => [
                'Le jeu est très petit : la croissance par feuille surapprend vite et les réglages par défaut (20 observations par feuille) bloquent l’apprentissage.',
                'Vous avez besoin d’un modèle simple à expliquer par des règles ou des coefficients.',
                'Vous ne pouvez pas fixer threads et graine alors que la reproductibilité exacte est exigée.',
            ],
            'result_reading' => 'En Python, sur Breast Cancer et avec exactement le même découpage que la fiche XGBoost, l’arrêt précoce retient 195 arbres ; la log loss de validation vaut 0.0584. L’exactitude de test vaut 0.951 sur 143 tumeurs : 5 malignes sont classées bénignes et 2 bénignes classées malignes. XGBoost obtenait 0.965 sur ce même test : l’écart représente deux tumeurs, trop peu pour départager les deux méthodes sans validation croisée. En R, comme pour XGBoost, Iris binaire (virginica contre les autres) remplace Breast Cancer, absent de R ; le découpage est le même que dans la fiche XGBoost R. LightGBM retient 57 arbres et obtient 0.892 sur 37 fleurs, avec 3 fleurs « autres » prédites virginica et 1 virginica manquée. Les données diffèrent entre Python et R : comparez la démarche, pas les chiffres.',
            'report_sentence' => 'Un modèle LightGBM (15 feuilles par arbre au plus, taux d’apprentissage 0,05, arrêt précoce après 20 arbres sans progrès, [195] arbres retenus) atteint une exactitude de [0,951] sur le jeu de test stratifié.',
            'common_errors' => [
                'Augmenter num_leaves sans limiter min_child_samples ou max_depth : les arbres asymétriques surapprennent.',
                'Garder les réglages par défaut sur un très petit jeu : avec 20 observations minimum par feuille, presque aucune coupure n’est possible.',
                'Oublier subsample_freq (bagging_freq en R) : sans lui, subsample (bagging_fraction) n’a aucun effet.',
                'Laisser LightGBM afficher ses messages d’avertissement et ses journaux sans verbose = -1, ce qui noie la sortie utile.',
                'Évaluer l’arrêt précoce sur le jeu de test au lieu d’un jeu de validation séparé.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => 'boosting',
            'taxonomies' => ['domaine-machine-learning', 'objectif-classification', 'etape-entrainer', 'etape-evaluer', 'outil-lightgbm', 'outil-scikit-learn'],
            'variants' => [
                [
                    'slug' => 'python-lightgbm',
                    'language' => 'python',
                    'libraries' => ['lightgbm', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'lightgbm 4.6.0', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'lightgbm 4.6.0', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
Arbres retenus : 195
Log loss de validation : 0.0584
Exactitude test : 0.951
Matrice de confusion (0 = maligne, 1 = bénigne) :
[[48  5]
 [ 2 88]]
OUTPUT,
                    'code' => <<<'PY'
import lightgbm as lgb
from sklearn.datasets import load_breast_cancer
from sklearn.metrics import accuracy_score, confusion_matrix
from sklearn.model_selection import train_test_split

X, y = load_breast_cancer(return_X_y=True, as_frame=True)  # 569 tumeurs, 30 mesures ; 1 = bénigne.
X_temp, X_test, y_temp, y_test = train_test_split(X, y, test_size=0.25, stratify=y, random_state=42)
X_train, X_valid, y_train, y_valid = train_test_split(  # Validation pour l'arrêt précoce.
    X_temp, y_temp, test_size=0.2, stratify=y_temp, random_state=42
)

modele = lgb.LGBMClassifier(
    n_estimators=500, learning_rate=0.05, num_leaves=15, max_depth=-1,  # Croissance par feuille.
    min_child_samples=20, subsample=0.8, subsample_freq=1, colsample_bytree=0.8,
    reg_lambda=1.0, random_state=42, n_jobs=1, verbose=-1,
)
modele.fit(
    X_train, y_train, eval_set=[(X_valid, y_valid)], eval_metric="binary_logloss",
    callbacks=[lgb.early_stopping(stopping_rounds=20, verbose=False)],
)
predictions = modele.predict(X_test)  # Utilise la meilleure itération.

print("Arbres retenus :", modele.best_iteration_)
print("Log loss de validation :", round(modele.best_score_["valid_0"]["binary_logloss"], 4))
print("Exactitude test :", round(accuracy_score(y_test, predictions), 3))
print("Matrice de confusion (0 = maligne, 1 = bénigne) :")
print(confusion_matrix(y_test, predictions))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'lightgbm fournit LGBMClassifier et la fonction de rappel early_stopping ; scikit-learn fournit les données, le découpage et les mesures.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Trois lots stratifiés', 'explanation' => 'as_frame=True garde les noms de colonnes. Le test (25 %) est mis de côté, puis 20 % du reste sert de validation pour l’arrêt précoce.', 'line_start' => 6, 'line_end' => 10],
                        ['title' => 'Régler le modèle', 'explanation' => 'num_leaves limite le nombre de feuilles de chaque arbre (croissance feuille à feuille) ; max_depth=-1 ne limite pas la profondeur. min_child_samples, subsample, colsample_bytree et reg_lambda régularisent ; verbose=-1 coupe les messages.', 'line_start' => 12, 'line_end' => 16],
                        ['title' => 'Entraîner avec arrêt précoce', 'explanation' => 'La log loss est suivie sur le jeu de validation ; early_stopping arrête l’ajout d’arbres après 20 tours sans progrès. predict utilise ensuite la meilleure itération.', 'line_start' => 17, 'line_end' => 21],
                        ['title' => 'Lire les résultats', 'explanation' => 'best_iteration_ donne directement le nombre d’arbres retenus ; best_score_ la log loss de validation correspondante. Exactitude et matrice de confusion portent sur le test.', 'line_start' => 23, 'line_end' => 27],
                    ],
                    'parameters' => [
                        ['name' => 'num_leaves', 'role' => 'Nombre maximal de feuilles par arbre : le principal paramètre de complexité.', 'effect_if_increased' => 'Arbres plus riches et plus précis sur l’entraînement, avec un fort risque de surapprentissage.', 'starting_value' => '15 à 31'],
                        ['name' => 'learning_rate / n_estimators', 'role' => 'Poids de chaque arbre et nombre maximal d’arbres.', 'effect_if_increased' => 'Un pas plus grand demande moins d’arbres mais apprend plus brutalement.', 'starting_value' => '0.05 et 500 avec arrêt précoce'],
                        ['name' => 'max_depth', 'role' => 'Profondeur maximale ; -1 signifie sans limite.', 'effect_if_increased' => 'Une limite positive empêche les branches très profondes propres à la croissance par feuille.', 'starting_value' => '-1, ou 5 à 8 si le modèle surapprend'],
                        ['name' => 'min_child_samples', 'role' => 'Nombre minimal d’observations par feuille.', 'effect_if_increased' => 'Arbres plus prudents ; trop grand sur un petit jeu, il empêche les coupures.', 'starting_value' => '20'],
                        ['name' => 'subsample / subsample_freq / colsample_bytree', 'role' => 'Part des lignes tirées, fréquence de ce tirage (tous les k arbres) et part des colonnes par arbre.', 'effect_if_increased' => 'Des valeurs plus faibles ajoutent du hasard qui régularise ; subsample_freq=0 désactive le tirage des lignes.', 'starting_value' => '0.8, 1 et 0.8'],
                        ['name' => 'reg_lambda / verbose / n_jobs', 'role' => 'Pénalité L2 des feuilles, niveau de messages et nombre de cœurs.', 'effect_if_increased' => 'Une pénalité plus forte rend les feuilles plus prudentes ; verbose=-1 supprime les messages ; n_jobs=1 assure la reproductibilité.', 'starting_value' => '1.0, -1 et 1'],
                    ],
                ],
                [
                    'slug' => 'r-lightgbm',
                    'language' => 'r',
                    'libraries' => ['lightgbm'],
                    'target_versions' => ['R 4.5.2', 'lightgbm 4.7.0'],
                    'tested_versions' => ['R 4.5.2', 'lightgbm 4.7.0'],
                    'sample_output' => <<<'OUTPUT'
Arbres retenus : 57
Exactitude test : 0.892
       Predit
Observe  0  1
      0 22  3
      1  1 11
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(lightgbm))

X <- as.matrix(iris[, 1:4])
y <- as.integer(iris$Species == "virginica") # 1 = virginica, 0 = autres espèces.

set.seed(42) # Découpage stratifié : 60 % entraînement, 15 % validation, 25 % test.
lot <- character(nrow(X))
for (indices in split(seq_len(nrow(X)), y)) {
  tailles <- round(c(0.6, 0.15) * length(indices)) # Entraînement, validation.
  lot[sample(indices)] <- rep(c("train", "valid", "test"), c(tailles, length(indices) - sum(tailles)))
}
d_train <- lgb.Dataset(X[lot == "train", ], label = y[lot == "train"])
d_valid <- lgb.Dataset.create.valid(d_train, X[lot == "valid", ], label = y[lot == "valid"])

parametres <- list(
  objective = "binary", metric = "binary_logloss", learning_rate = 0.05,
  num_leaves = 7, max_depth = -1, min_data_in_leaf = 5, # Petit jeu : feuilles plus petites.
  bagging_fraction = 0.8, bagging_freq = 1, feature_fraction = 0.8, lambda_l2 = 1,
  num_threads = 1, seed = 42, deterministic = TRUE, verbose = -1
)
modele <- lgb.train(
  params = parametres, data = d_train, nrounds = 500,
  valids = list(validation = d_valid), early_stopping_rounds = 20, verbose = -1
)
probabilites <- predict(modele, X[lot == "test", ]) # Meilleure itération utilisée.
predictions <- as.integer(probabilites >= 0.5)

cat("Arbres retenus :", modele$best_iter, "\n")
cat("Exactitude test :", round(mean(predictions == y[lot == "test"]), 3), "\n")
print(table(Observe = y[lot == "test"], Predit = predictions))
R,
                    'explanations' => [
                        ['title' => 'Charger lightgbm et préparer les données', 'explanation' => 'lightgbm attend une matrice numérique ; Iris binaire (1 = virginica) remplace Breast Cancer, qui n’est pas intégré à R.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Trois lots et jeux LightGBM', 'explanation' => 'Le découpage stratifié 60 / 15 / 25 % est identique à celui de la fiche XGBoost. lgb.Dataset prépare les données ; lgb.Dataset.create.valid crée la validation avec les mêmes intervalles que l’entraînement.', 'line_start' => 6, 'line_end' => 13],
                        ['title' => 'Définir les paramètres', 'explanation' => 'num_leaves = 7 et min_data_in_leaf = 5 sont adaptés à un jeu de 90 fleurs d’entraînement. bagging_fraction et feature_fraction tirent lignes et colonnes ; num_threads, seed et deterministic garantissent la reproductibilité ; verbose = -1 coupe les messages.', 'line_start' => 15, 'line_end' => 20],
                        ['title' => 'Entraîner, puis prédire', 'explanation' => 'lgb.train suit la log loss sur valids et s’arrête après 20 arbres sans progrès. predict renvoie des probabilités en utilisant la meilleure itération ; le seuil 0,5 donne les classes.', 'line_start' => 21, 'line_end' => 26],
                        ['title' => 'Lire les résultats', 'explanation' => 'best_iter donne le nombre d’arbres retenus ; l’exactitude et la matrice de confusion portent sur le test.', 'line_start' => 28, 'line_end' => 30],
                    ],
                    'parameters' => [
                        ['name' => 'num_leaves', 'role' => 'Nombre maximal de feuilles par arbre.', 'effect_if_increased' => 'Arbres plus complexes, risque de surapprentissage accru.', 'starting_value' => '7 sur un petit jeu, 31 par défaut'],
                        ['name' => 'min_data_in_leaf', 'role' => 'Nombre minimal d’observations par feuille.', 'effect_if_increased' => 'Arbres plus prudents ; la valeur par défaut (20) bloque presque tout sur Iris.', 'starting_value' => '5 sur Iris'],
                        ['name' => 'learning_rate / nrounds', 'role' => 'Poids de chaque arbre et nombre maximal d’arbres.', 'effect_if_increased' => 'Un pas plus grand demande moins d’arbres mais apprend plus brutalement.', 'starting_value' => '0.05 et 500'],
                        ['name' => 'bagging_fraction / bagging_freq / feature_fraction', 'role' => 'Part des lignes tirées, fréquence du tirage et part des colonnes par arbre.', 'effect_if_increased' => 'Des valeurs plus faibles régularisent ; bagging_freq = 0 désactive le tirage des lignes.', 'starting_value' => '0.8, 1 et 0.8'],
                        ['name' => 'lambda_l2 / max_depth', 'role' => 'Pénalité L2 des feuilles et profondeur maximale (-1 = sans limite).', 'effect_if_increased' => 'Une pénalité plus forte ou une profondeur limitée rendent le modèle plus prudent.', 'starting_value' => '1 et -1'],
                        ['name' => 'early_stopping_rounds / num_threads / verbose', 'role' => 'Patience de l’arrêt précoce, nombre de cœurs et niveau de messages.', 'effect_if_increased' => 'Une patience plus grande tolère des plateaux ; num_threads = 1 et deterministic = TRUE assurent la reproductibilité.', 'starting_value' => '20, 1 et -1'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'knn',
            'title' => 'k plus proches voisins (k-NN)',
            'level' => 'debutant',
            'summary' => 'Classer une observation selon la classe majoritaire de ses k voisins les plus proches, après mise à l’échelle des variables.',
            'principle' => 'La méthode des k plus proches voisins (k-nearest neighbors, k-NN) ne construit pas de modèle à proprement parler : elle mémorise l’entraînement. Pour classer une nouvelle fleur, elle calcule sa distance à toutes les fleurs connues, souvent la distance euclidienne (la longueur à vol d’oiseau), retient les k plus proches et attribue la classe majoritaire parmi elles. Le choix de k règle la souplesse : k = 1 suit chaque point, au risque de suivre le bruit ; un grand k lisse la frontière, au risque de gommer les vraies différences. Comme tout repose sur des distances, les variables doivent être mises à la même échelle : sans standardisation, une variable mesurée en milliers écraserait une variable mesurée en unités. Le paramètre k se choisit par validation croisée sur l’entraînement.',
            'when_to_use' => [
                'Vous voulez une méthode intuitive, facile à expliquer : « on regarde les cas les plus ressemblants ».',
                'Les variables sont numériques, peu nombreuses et peuvent être mises à la même échelle.',
                'Le jeu d’entraînement est de taille modeste, car chaque prédiction parcourt toutes les observations.',
            ],
            'when_to_avoid' => [
                'Vous avez beaucoup de variables : en grande dimension, toutes les distances se ressemblent et les voisins perdent leur sens.',
                'Le jeu est très volumineux et les prédictions doivent être rapides.',
                'Les variables sont surtout qualitatives ou n’ont pas été mises à l’échelle.',
            ],
            'result_reading' => 'En Python, la validation croisée à 5 plis sur l’entraînement donne la même exactitude moyenne (0.946) pour k = 1, 5 et 15 : sur Iris standardisé, le résultat est peu sensible à k dans cette plage. Avec k = 50, plus de la moitié des fleurs d’entraînement de chaque pli votent : la frontière devient trop lisse et l’exactitude tombe à 0.858. Avec k = 5, l’exactitude de test vaut 0.921 (35 fleurs sur 38) : 3 virginica sont prédites versicolor. En R, knn.cv évalue chaque fleur d’entraînement avec toutes les autres (leave-one-out) : 0.946 pour k = 1 et 5, 0.973 pour k = 15, 0.901 pour k = 50, soit la même tendance. Le test R (39 fleurs) donne 0.923 : une setosa et 2 virginica sont prédites versicolor. Les fleurs du test ne sont pas les mêmes en Python et en R (découpages différents), ce qui explique ces petits écarts.',
            'report_sentence' => 'Après standardisation des variables, un classifieur k-NN à k = [5] voisins, choisi par validation croisée sur l’entraînement, obtient une exactitude de [0,921] sur le jeu de test stratifié.',
            'common_errors' => [
                'Oublier de standardiser : la variable de plus grande amplitude décide seule des voisins.',
                'Ajuster la standardisation sur toutes les données avant le découpage, ce qui fait fuir de l’information du test.',
                'Choisir k en regardant le score de test au lieu d’une validation croisée sur l’entraînement.',
                'Prendre un k pair en classification binaire, ce qui provoque des égalités de vote.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => 'neighbors',
            'taxonomies' => ['domaine-machine-learning', 'objectif-classification', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
k =  1 : exactitude moyenne en validation croisée = 0.946
k =  5 : exactitude moyenne en validation croisée = 0.946
k = 15 : exactitude moyenne en validation croisée = 0.946
k = 50 : exactitude moyenne en validation croisée = 0.858
Exactitude test (k = 5) : 0.921
[[12  0  0]
 [ 0 13  0]
 [ 0  3 10]]
OUTPUT,
                    'code' => <<<'PY'
from sklearn.datasets import load_iris
from sklearn.metrics import accuracy_score, confusion_matrix
from sklearn.model_selection import cross_val_score, train_test_split
from sklearn.neighbors import KNeighborsClassifier
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler

donnees = load_iris(as_frame=True)
X_train, X_test, y_train, y_test = train_test_split(
    donnees.data, donnees.target, test_size=0.25, stratify=donnees.target, random_state=42
)

# Choisir k par validation croisée sur l'entraînement seulement.
for k in (1, 5, 15, 50):
    candidat = make_pipeline(StandardScaler(), KNeighborsClassifier(n_neighbors=k))
    score = cross_val_score(candidat, X_train, y_train, cv=5).mean()
    print(f"k = {k:>2} : exactitude moyenne en validation croisée = {score:.3f}")

modele = make_pipeline(
    StandardScaler(),  # Mêmes échelles pour toutes les mesures.
    KNeighborsClassifier(n_neighbors=5, weights="uniform", metric="minkowski", p=2),
)
modele.fit(X_train, y_train)
predictions = modele.predict(X_test)

print("Exactitude test (k = 5) :", round(accuracy_score(y_test, predictions), 3))
print(confusion_matrix(y_test, predictions))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'KNeighborsClassifier réalise le vote des voisins ; StandardScaler et make_pipeline enchaînent mise à l’échelle et modèle ; cross_val_score sert au choix de k.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Séparer entraînement et test', 'explanation' => 'Un quart des fleurs est réservé au test, avec stratification et graine fixe.', 'line_start' => 8, 'line_end' => 11],
                        ['title' => 'Comparer plusieurs valeurs de k', 'explanation' => 'Pour chaque k, le pipeline est évalué par validation croisée à 5 plis sur l’entraînement seulement. Le scaler est réajusté dans chaque pli, ce qui évite toute fuite de données.', 'line_start' => 13, 'line_end' => 17],
                        ['title' => 'Entraîner le modèle retenu', 'explanation' => 'Le pipeline standardise les mesures avec les moyennes et écarts-types de l’entraînement, puis mémorise les fleurs. predict cherche les 5 voisins de chaque fleur du test.', 'line_start' => 19, 'line_end' => 24],
                        ['title' => 'Évaluer', 'explanation' => 'L’exactitude résume les bonnes réponses ; la matrice de confusion (lignes = vraies classes) montre quelles espèces sont confondues.', 'line_start' => 26, 'line_end' => 27],
                    ],
                    'parameters' => [
                        ['name' => 'n_neighbors', 'role' => 'Nombre k de voisins consultés pour chaque prédiction.', 'effect_if_increased' => 'Frontière plus lisse et plus stable ; trop grand, le modèle ignore les différences locales.', 'starting_value' => '5, à régler par validation croisée'],
                        ['name' => 'weights', 'role' => 'Poids des voisins dans le vote : "uniform" (égaux) ou "distance" (les plus proches comptent plus).', 'effect_if_increased' => '"distance" réduit l’influence des voisins éloignés, utile quand k est grand.', 'starting_value' => '"uniform"'],
                        ['name' => 'metric / p', 'role' => 'Distance utilisée ; avec "minkowski", p = 2 donne la distance euclidienne et p = 1 la distance de Manhattan.', 'effect_if_increased' => 'Un p plus grand donne plus de poids à la plus grande différence entre deux variables.', 'starting_value' => '"minkowski" avec p=2'],
                        ['name' => 'StandardScaler', 'role' => 'Centre et réduit chaque variable avant le calcul des distances.', 'effect_if_increased' => 'Sans lui, la variable de plus grande amplitude domine les distances.', 'starting_value' => 'Toujours, dans un pipeline'],
                        ['name' => 'cv', 'role' => 'Nombre de plis de la validation croisée utilisée pour comparer les k.', 'effect_if_increased' => 'Estimation plus stable, mais plus de calculs et des plis plus petits à valider.', 'starting_value' => '5'],
                    ],
                ],
                [
                    'slug' => 'r-class',
                    'language' => 'r',
                    'libraries' => ['class'],
                    'target_versions' => ['R 4.5.2', 'class 7.3-23'],
                    'tested_versions' => ['R 4.5.2', 'class 7.3-23'],
                    'sample_output' => <<<'OUTPUT'
k =  1 : exactitude leave-one-out = 0.946
k =  5 : exactitude leave-one-out = 0.946
k = 15 : exactitude leave-one-out = 0.973
k = 50 : exactitude leave-one-out = 0.901
Exactitude test (k = 5) : 0.923
            Predit
Observe      setosa versicolor virginica
  setosa         12          1         0
  versicolor      0         13         0
  virginica       0          2        11
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(class))

set.seed(42) # Découpage et départage des égalités reproductibles.
indices_train <- unlist(lapply(split(seq_len(nrow(iris)), iris$Species), function(indices) {
  sample(indices, size = floor(0.75 * length(indices)))
}), use.names = FALSE)
X_train <- scale(iris[indices_train, 1:4]) # Moyennes et écarts-types de l'entraînement.
X_test <- scale(iris[-indices_train, 1:4],
  center = attr(X_train, "scaled:center"), scale = attr(X_train, "scaled:scale")
)
y_train <- iris$Species[indices_train]
y_test <- iris$Species[-indices_train]

# Choisir k par validation « leave-one-out » sur l'entraînement seulement.
for (k in c(1, 5, 15, 50)) {
  score <- mean(knn.cv(X_train, cl = y_train, k = k) == y_train)
  cat(sprintf("k = %2d : exactitude leave-one-out = %.3f\n", k, score))
}

predictions <- knn(X_train, X_test, cl = y_train, k = 5)
cat("Exactitude test (k = 5) :", round(mean(predictions == y_test), 3), "\n")
print(table(Observe = y_test, Predit = predictions))
R,
                    'explanations' => [
                        ['title' => 'Charger class', 'explanation' => 'Le package class, livré avec R, fournit knn et knn.cv.', 'line_start' => 1, 'line_end' => 1],
                        ['title' => 'Découper de façon stratifiée', 'explanation' => '75 % des fleurs de chaque espèce vont à l’entraînement. set.seed fixe aussi le tirage au sort que knn utilise pour départager les votes à égalité.', 'line_start' => 3, 'line_end' => 6],
                        ['title' => 'Standardiser sans fuite', 'explanation' => 'scale calcule moyennes et écarts-types sur l’entraînement ; le test est standardisé avec ces mêmes valeurs, récupérées par attr. Les classes sont stockées à part.', 'line_start' => 7, 'line_end' => 12],
                        ['title' => 'Comparer plusieurs valeurs de k', 'explanation' => 'knn.cv classe chaque fleur d’entraînement à partir de toutes les autres (leave-one-out, un contre tous) ; la moyenne des bonnes réponses compare les k.', 'line_start' => 14, 'line_end' => 18],
                        ['title' => 'Prédire et évaluer', 'explanation' => 'knn prend l’entraînement, le test et les classes connues, et renvoie directement les classes prédites. Exactitude et matrice de confusion suivent.', 'line_start' => 20, 'line_end' => 22],
                    ],
                    'parameters' => [
                        ['name' => 'k', 'role' => 'Nombre de voisins consultés.', 'effect_if_increased' => 'Frontière plus lisse ; trop grand, le modèle ignore les différences locales.', 'starting_value' => '5, à régler par validation'],
                        ['name' => 'cl', 'role' => 'Classes connues des observations d’entraînement.', 'effect_if_increased' => 'Pas d’ordre : doit être un facteur aligné ligne à ligne avec l’entraînement.', 'starting_value' => 'y_train'],
                        ['name' => 'center / scale (dans scale)', 'role' => 'Moyennes et écarts-types appliqués au test, issus de l’entraînement.', 'effect_if_increased' => 'Recalculer ces valeurs sur le test introduirait une fuite et des échelles incohérentes.', 'starting_value' => 'attr(X_train, "scaled:center") et "scaled:scale"'],
                        ['name' => 'knn.cv', 'role' => 'Validation « leave-one-out » : chaque observation est classée par les autres.', 'effect_if_increased' => 'Pas de réglage : coûteux sur de gros jeux, idéal sur un petit jeu comme Iris.', 'starting_value' => 'Pour choisir k'],
                        ['name' => 'set.seed', 'role' => 'Fixe le découpage et le départage aléatoire des égalités.', 'effect_if_increased' => 'Une autre graine change les fleurs du test et parfois quelques votes à égalité.', 'starting_value' => '42'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'svm',
            'title' => 'SVM : machines à vecteurs de support',
            'level' => 'intermediaire',
            'summary' => 'Séparer les classes par la frontière de marge maximale, éventuellement courbe grâce à l’astuce du noyau.',
            'principle' => 'Une machine à vecteurs de support (support vector machine, SVM) cherche la frontière qui sépare les classes en laissant la plus grande marge possible, c’est-à-dire le plus grand couloir vide de part et d’autre. Seules les observations proches de la frontière, les vecteurs de support, déterminent sa position. Comme les classes se chevauchent souvent, une marge souple (soft margin) tolère des erreurs : le paramètre C fixe le prix de ces erreurs. Un petit C accepte des erreurs pour garder une marge large, un grand C serre les données au risque de surapprendre. L’astuce du noyau (kernel trick) permet de tracer des frontières courbes : le noyau RBF (radial, gaussien) mesure la ressemblance entre deux points, et gamma règle la portée de chaque point (grand gamma = influence très locale). Comme la SVM repose sur des distances, les variables doivent être standardisées.',
            'when_to_use' => [
                'Vous avez un nombre modéré d’observations (quelques centaines à quelques dizaines de milliers) et des variables numériques.',
                'La frontière entre classes est complexe mais vous voulez un modèle robuste avec peu de paramètres.',
                'Les variables sont nombreuses par rapport aux observations (texte vectorisé, données génomiques) : le noyau linéaire y est souvent efficace.',
            ],
            'when_to_avoid' => [
                'Le jeu est très volumineux : le temps d’entraînement d’une SVM à noyau croît rapidement avec le nombre de lignes.',
                'Vous avez besoin de probabilités bien calibrées ou d’une interprétation simple des variables.',
                'Les variables ne peuvent pas être mises à l’échelle de façon cohérente.',
            ],
            'result_reading' => 'En Python, la validation croisée sur l’entraînement montre l’effet de C : avec C = 0.1, la marge est large, 91 fleurs sur 112 sont vecteurs de support et l’exactitude moyenne n’est que de 0.885. Avec C = 1, il ne reste que 40 vecteurs de support et l’exactitude monte à 0.955 ; C = 10 serre encore la frontière (28 vecteurs) sans gain (0.955). Le modèle final (C = 1) obtient 0.947 sur le test : 36 fleurs sur 38, une versicolor et une virginica échangées. En R, la tendance est la même : 93, 42 puis 31 vecteurs de support, et une exactitude de validation croisée de 0.883, 0.982 et 0.955. Le test R (39 fleurs) donne 0.897, avec une setosa et 3 virginica prédites versicolor. Les découpages et les plis de validation diffèrent entre Python et R, d’où ces écarts ; l’ordre de grandeur et l’effet de C se retrouvent dans les deux langages.',
            'report_sentence' => 'Une SVM à noyau RBF (C = [1], gamma = 1/nombre de variables, variables standardisées) obtient une exactitude de [0,947] sur le jeu de test stratifié ; C a été choisi par validation croisée sur l’entraînement.',
            'common_errors' => [
                'Oublier de standardiser les variables : le noyau RBF devient dominé par la variable de plus grande amplitude.',
                'Régler C et gamma séparément ou sur le jeu de test : ils interagissent et se choisissent ensemble par validation croisée.',
                'Interpréter la sortie de decision_function comme une probabilité.',
                'Lancer une SVM à noyau sur des centaines de milliers de lignes sans mesurer le temps de calcul.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => 'margin',
            'taxonomies' => ['domaine-machine-learning', 'objectif-classification', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn', 'outil-e1071'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
C =  0.1 : validation croisée = 0.885 ; vecteurs de support = 91
C =    1 : validation croisée = 0.955 ; vecteurs de support = 40
C =   10 : validation croisée = 0.955 ; vecteurs de support = 28
Exactitude test (C = 1) : 0.947
[[12  0  0]
 [ 0 12  1]
 [ 0  1 12]]
OUTPUT,
                    'code' => <<<'PY'
from sklearn.datasets import load_iris
from sklearn.metrics import accuracy_score, confusion_matrix
from sklearn.model_selection import cross_val_score, train_test_split
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler
from sklearn.svm import SVC

donnees = load_iris(as_frame=True)
X_train, X_test, y_train, y_test = train_test_split(
    donnees.data, donnees.target, test_size=0.25, stratify=donnees.target, random_state=42
)

# Effet de C : marge large (C petit) ou ajustement serré (C grand).
for C in (0.1, 1, 10):
    candidat = make_pipeline(StandardScaler(), SVC(kernel="rbf", C=C, gamma="scale"))
    score = cross_val_score(candidat, X_train, y_train, cv=5).mean()
    vecteurs = candidat.fit(X_train, y_train)[-1].n_support_.sum()
    print(f"C = {C:>4} : validation croisée = {score:.3f} ; vecteurs de support = {vecteurs}")

modele = make_pipeline(StandardScaler(), SVC(kernel="rbf", C=1, gamma="scale"))
modele.fit(X_train, y_train)
predictions = modele.predict(X_test)

print("Exactitude test (C = 1) :", round(accuracy_score(y_test, predictions), 3))
print(confusion_matrix(y_test, predictions))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'SVC est la SVM de classification de scikit-learn ; le pipeline associe la standardisation au modèle.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Séparer entraînement et test', 'explanation' => 'Un quart des fleurs est réservé au test, en conservant la proportion de chaque espèce.', 'line_start' => 8, 'line_end' => 11],
                        ['title' => 'Mesurer l’effet de C', 'explanation' => 'Pour trois valeurs de C, la validation croisée à 5 plis estime l’exactitude sur l’entraînement. Le pipeline est ensuite ajusté pour compter les vecteurs de support du modèle SVC (dernière étape, [-1]).', 'line_start' => 13, 'line_end' => 17],
                        ['title' => 'Entraîner le modèle retenu', 'explanation' => 'Le noyau RBF avec C = 1 et gamma="scale" est ajusté sur tout l’entraînement, puis classe les fleurs du test.', 'line_start' => 19, 'line_end' => 21],
                        ['title' => 'Évaluer', 'explanation' => 'L’exactitude et la matrice de confusion résument les erreurs sur le test.', 'line_start' => 23, 'line_end' => 25],
                    ],
                    'parameters' => [
                        ['name' => 'kernel', 'role' => 'Forme de la frontière : "linear" (droite), "rbf" (courbe gaussienne), "poly" (polynomiale).', 'effect_if_increased' => 'Pas d’ordre : "rbf" est un bon défaut, "linear" convient quand les variables sont très nombreuses.', 'starting_value' => '"rbf"'],
                        ['name' => 'C', 'role' => 'Coût des erreurs de classement à l’intérieur de la marge.', 'effect_if_increased' => 'Marge plus étroite, moins de vecteurs de support, risque de surapprentissage.', 'starting_value' => '1, à régler entre 0.1 et 100'],
                        ['name' => 'gamma', 'role' => 'Portée de l’influence de chaque point pour le noyau RBF ; "scale" vaut 1 / (nombre de variables × variance des données).', 'effect_if_increased' => 'Influence plus locale et frontière plus sinueuse, au risque de surapprendre.', 'starting_value' => '"scale"'],
                        ['name' => 'StandardScaler', 'role' => 'Met les variables à la même échelle avant le calcul du noyau.', 'effect_if_increased' => 'Indispensable : sans lui, gamma et C n’ont pas le même sens pour chaque variable.', 'starting_value' => 'Dans le pipeline'],
                        ['name' => 'cv', 'role' => 'Nombre de plis de validation croisée pour comparer les valeurs de C.', 'effect_if_increased' => 'Estimation plus stable, mais plus de calcul.', 'starting_value' => '5'],
                    ],
                ],
                [
                    'slug' => 'r-e1071',
                    'language' => 'r',
                    'libraries' => ['e1071'],
                    'target_versions' => ['R 4.5.2', 'e1071 1.7-16'],
                    'tested_versions' => ['R 4.5.2', 'e1071 1.7-16'],
                    'sample_output' => <<<'OUTPUT'
cost =  0.1 : validation croisée = 0.883 ; vecteurs de support = 93
cost =  1.0 : validation croisée = 0.982 ; vecteurs de support = 42
cost = 10.0 : validation croisée = 0.955 ; vecteurs de support = 31
Exactitude test (cost = 1) : 0.897
            Predit
Observe      setosa versicolor virginica
  setosa         12          1         0
  versicolor      0         13         0
  virginica       0          3        10
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(e1071))

set.seed(42) # Découpage et validation croisée reproductibles.
indices_train <- unlist(lapply(split(seq_len(nrow(iris)), iris$Species), function(indices) {
  sample(indices, size = floor(0.75 * length(indices)))
}), use.names = FALSE)
entrainement <- iris[indices_train, ]
test <- iris[-indices_train, ]

# Effet de cost : marge large (petit) ou ajustement serré (grand).
for (cout in c(0.1, 1, 10)) {
  candidat <- svm(Species ~ ., data = entrainement, kernel = "radial",
                  cost = cout, gamma = 0.25, scale = TRUE, cross = 5)
  cat(sprintf("cost = %4.1f : validation croisée = %.3f ; vecteurs de support = %d\n",
              cout, candidat$tot.accuracy / 100, candidat$tot.nSV))
}

modele <- svm(Species ~ ., data = entrainement, kernel = "radial",
              cost = 1, gamma = 0.25, scale = TRUE)
predictions <- predict(modele, newdata = test)
cat("Exactitude test (cost = 1) :", round(mean(predictions == test$Species), 3), "\n")
print(table(Observe = test$Species, Predit = predictions))
R,
                    'explanations' => [
                        ['title' => 'Charger e1071', 'explanation' => 'e1071 donne accès en R à la bibliothèque libsvm, la même que celle utilisée par scikit-learn.', 'line_start' => 1, 'line_end' => 1],
                        ['title' => 'Découper de façon stratifiée', 'explanation' => '75 % des fleurs de chaque espèce vont à l’entraînement ; set.seed fixe ce tirage et la répartition des plis de validation croisée.', 'line_start' => 3, 'line_end' => 8],
                        ['title' => 'Mesurer l’effet de cost', 'explanation' => 'Pour chaque valeur de cost, cross = 5 lance une validation croisée à 5 plis ; tot.accuracy est exprimée en pourcentage, d’où la division par 100. tot.nSV compte les vecteurs de support.', 'line_start' => 10, 'line_end' => 16],
                        ['title' => 'Entraîner, prédire et évaluer', 'explanation' => 'Le modèle retenu (cost = 1) est ajusté sur tout l’entraînement ; scale = TRUE standardise les variables avec les paramètres de l’entraînement, réappliqués automatiquement au test par predict.', 'line_start' => 18, 'line_end' => 22],
                    ],
                    'parameters' => [
                        ['name' => 'kernel', 'role' => 'Forme de la frontière : "linear", "radial" (RBF), "polynomial" ou "sigmoid".', 'effect_if_increased' => 'Pas d’ordre : "radial" est le défaut le plus courant.', 'starting_value' => '"radial"'],
                        ['name' => 'cost', 'role' => 'Coût des erreurs de classement (le C de la théorie).', 'effect_if_increased' => 'Marge plus étroite, moins de vecteurs de support, risque de surapprentissage.', 'starting_value' => '1'],
                        ['name' => 'gamma', 'role' => 'Portée de chaque point pour le noyau radial ; par défaut 1 / nombre de variables.', 'effect_if_increased' => 'Frontière plus sinueuse et plus locale.', 'starting_value' => '0.25 pour quatre variables'],
                        ['name' => 'scale', 'role' => 'Standardise les variables avant l’apprentissage.', 'effect_if_increased' => 'TRUE est recommandé ; FALSE laisse les variables de grande amplitude dominer.', 'starting_value' => 'TRUE'],
                        ['name' => 'cross', 'role' => 'Nombre de plis d’une validation croisée calculée pendant l’ajustement.', 'effect_if_increased' => 'Estimation plus stable, au prix de plusieurs ajustements supplémentaires.', 'starting_value' => '5 pour comparer des réglages, 0 sinon'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'naive-bayes',
            'title' => 'Bayes naïf : classifieur bayésien naïf',
            'level' => 'debutant',
            'summary' => 'Calculer la probabilité de chaque classe avec la formule de Bayes, en supposant les variables indépendantes dans chaque classe.',
            'principle' => 'Le classifieur bayésien naïf (naive Bayes) applique la formule de Bayes : la probabilité d’une classe sachant les mesures est proportionnelle à la fréquence de la classe multipliée par la vraisemblance des mesures dans cette classe. Il fait une hypothèse forte, dite « naïve » : à l’intérieur d’une classe, les variables sont indépendantes. La vraisemblance devient alors un simple produit de probabilités, une par variable, ce qui rend le calcul très rapide même avec beaucoup de variables. La version gaussienne suppose que chaque variable suit une loi normale dans chaque classe et n’estime qu’une moyenne et un écart-type par variable et par classe. La version multinomiale, adaptée aux comptages (nombre d’occurrences de chaque mot dans un texte), estime la fréquence de chaque modalité par classe. L’hypothèse d’indépendance est presque toujours fausse, mais le classement reste souvent correct ; en revanche, les probabilités annoncées sont souvent trop proches de 0 ou de 1.',
            'when_to_use' => [
                'Vous voulez une référence très rapide, qui fonctionne même avec peu d’observations.',
                'Les variables sont nombreuses, par exemple des comptages de mots en classification de texte (version multinomiale).',
                'Vous cherchez un modèle simple dont les paramètres (moyennes par classe) se lisent directement.',
            ],
            'when_to_avoid' => [
                'Des variables sont fortement corrélées entre elles : l’hypothèse d’indépendance compte plusieurs fois la même information.',
                'Vous avez besoin de probabilités bien calibrées, par exemple pour un score de risque.',
                'Les variables continues sont très éloignées d’une loi normale dans chaque classe et vous utilisez la version gaussienne.',
            ],
            'result_reading' => 'En Python, les moyennes apprises de la longueur du pétale (1.48 cm pour setosa, 4.26 pour versicolor, 5.61 pour virginica) montrent que cette variable sépare bien les espèces. Pour les trois premières fleurs du test, la première est setosa avec une probabilité de 1.0 ; la deuxième hésite entre versicolor (0.639) et virginica (0.361) ; la troisième est versicolor à 1.000. Ces probabilités extrêmes sont typiques du Bayes naïf : l’hypothèse d’indépendance additionne des indices qui se recoupent. L’exactitude de test vaut 0.921, avec 1 versicolor et 2 virginica mal classées. En R, la table de Petal.Length donne la moyenne ([,1]) et l’écart-type ([,2]) par classe, par exemple 4.35 et 0.46 pour versicolor. Une fleur de chaque espèce est bien classée, avec 0.943 pour versicolor et 0.932 pour virginica. L’exactitude R vaut 0.923 sur 39 fleurs (3 virginica prédites versicolor). Les fleurs d’entraînement diffèrent entre Python et R, d’où des moyennes et des scores légèrement différents.',
            'report_sentence' => 'Un classifieur bayésien naïf gaussien obtient une exactitude de [0,921] sur le jeu de test stratifié ; ses probabilités, souvent proches de 0 ou de 1, ne sont pas interprétées comme des probabilités calibrées.',
            'common_errors' => [
                'Interpréter les probabilités du Bayes naïf comme fiables alors qu’elles sont souvent trop tranchées.',
                'Utiliser la version gaussienne sur des comptages, ou la version multinomiale sur des mesures continues négatives.',
                'Oublier le lissage de Laplace (laplace, alpha) avec des variables qualitatives : une modalité absente d’une classe annule toute la probabilité.',
                'Ignorer les fortes corrélations entre variables, qui violent l’hypothèse d’indépendance.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => 'confusion-matrix',
            'taxonomies' => ['domaine-machine-learning', 'objectif-classification', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn', 'outil-pandas', 'outil-e1071'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['scikit-learn', 'pandas'],
                    'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0', 'pandas 3.0.3'],
                    'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0', 'pandas 3.0.3'],
                    'sample_output' => <<<'OUTPUT'
Moyenne de la longueur du pétale par classe :
setosa        1.48
versicolor    4.26
virginica     5.61
Name: petal length (cm), dtype: float64
Probabilités pour les trois premières fleurs du test :
   setosa  versicolor  virginica
0     1.0       0.000      0.000
1     0.0       0.639      0.361
2     0.0       1.000      0.000
Exactitude test : 0.921
[[12  0  0]
 [ 0 12  1]
 [ 0  2 11]]
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd
from sklearn.datasets import load_iris
from sklearn.metrics import accuracy_score, confusion_matrix
from sklearn.model_selection import train_test_split
from sklearn.naive_bayes import GaussianNB

donnees = load_iris(as_frame=True)
X_train, X_test, y_train, y_test = train_test_split(
    donnees.data, donnees.target, test_size=0.25, stratify=donnees.target, random_state=42
)

modele = GaussianNB(var_smoothing=1e-9)  # Une loi normale par variable et par classe.
modele.fit(X_train, y_train)
predictions = modele.predict(X_test)

moyennes = pd.DataFrame(modele.theta_, index=donnees.target_names, columns=X_train.columns)
print("Moyenne de la longueur du pétale par classe :")
print(moyennes["petal length (cm)"].round(2))
print("Probabilités pour les trois premières fleurs du test :")
print(pd.DataFrame(modele.predict_proba(X_test[:3]), columns=donnees.target_names).round(3))
print("Exactitude test :", round(accuracy_score(y_test, predictions), 3))
print(confusion_matrix(y_test, predictions))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'GaussianNB est la version gaussienne du Bayes naïf ; pandas sert à afficher proprement les paramètres et les probabilités.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Séparer entraînement et test', 'explanation' => 'Un quart des fleurs est réservé au test, avec stratification et graine fixe.', 'line_start' => 7, 'line_end' => 10],
                        ['title' => 'Entraîner le modèle', 'explanation' => 'fit estime, pour chaque espèce, la fréquence de la classe ainsi que la moyenne et la variance de chaque mesure. predict choisit la classe la plus probable.', 'line_start' => 12, 'line_end' => 14],
                        ['title' => 'Lire les paramètres appris', 'explanation' => 'theta_ contient les moyennes par classe (lignes) et par variable (colonnes) ; on affiche celles de la longueur du pétale.', 'line_start' => 16, 'line_end' => 18],
                        ['title' => 'Probabilités et évaluation', 'explanation' => 'predict_proba donne la probabilité de chaque espèce pour trois fleurs du test. L’exactitude et la matrice de confusion résument ensuite les erreurs.', 'line_start' => 19, 'line_end' => 22],
                    ],
                    'parameters' => [
                        ['name' => 'var_smoothing', 'role' => 'Part de la plus grande variance ajoutée à toutes les variances, pour éviter une division par une variance nulle.', 'effect_if_increased' => 'Aplatit les lois normales : les probabilités deviennent moins tranchées et le modèle plus prudent.', 'starting_value' => '1e-9 (valeur par défaut)'],
                        ['name' => 'priors', 'role' => 'Probabilités a priori des classes ; non fixées ici, elles sont estimées par les fréquences de l’entraînement.', 'effect_if_increased' => 'Augmenter le prior d’une classe la rend plus souvent prédite.', 'starting_value' => 'None (fréquences observées)'],
                        ['name' => 'stratify', 'role' => 'Conserve la proportion des espèces dans l’entraînement et le test.', 'effect_if_increased' => 'Indispensable ici, car les priors sont estimés sur les fréquences de l’entraînement.', 'starting_value' => 'y'],
                        ['name' => 'random_state', 'role' => 'Graine du découpage.', 'effect_if_increased' => 'Une autre valeur donne un autre test ; le modèle lui-même est déterministe.', 'starting_value' => '42'],
                    ],
                ],
                [
                    'slug' => 'r-e1071',
                    'language' => 'r',
                    'libraries' => ['e1071'],
                    'target_versions' => ['R 4.5.2', 'e1071 1.7-16'],
                    'tested_versions' => ['R 4.5.2', 'e1071 1.7-16'],
                    'sample_output' => <<<'OUTPUT'
Moyenne et écart-type de la longueur du pétale par classe :
            Petal.Length
Y            [,1] [,2]
  setosa     1.49 0.16
  versicolor 4.35 0.46
  virginica  5.63 0.57
Probabilités pour une fleur de chaque espèce du test :
     setosa versicolor virginica
[1,]      1      0.000     0.000
[2,]      0      0.943     0.057
[3,]      0      0.068     0.932
Exactitude test : 0.923
            Predit
Observe      setosa versicolor virginica
  setosa         13          0         0
  versicolor      0         13         0
  virginica       0          3        10
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(e1071))

set.seed(42) # Rendre le découpage reproductible.
indices_train <- unlist(lapply(split(seq_len(nrow(iris)), iris$Species), function(indices) {
  sample(indices, size = floor(0.75 * length(indices)))
}), use.names = FALSE)
entrainement <- iris[indices_train, ]
test <- iris[-indices_train, ]

modele <- naiveBayes(Species ~ ., data = entrainement, laplace = 0)
predictions <- predict(modele, newdata = test)

cat("Moyenne et écart-type de la longueur du pétale par classe :\n")
print(round(modele$tables$Petal.Length, 2))
cat("Probabilités pour une fleur de chaque espèce du test :\n")
print(round(predict(modele, newdata = test[c(1, 14, 27), ], type = "raw"), 3))
cat("Exactitude test :", round(mean(predictions == test$Species), 3), "\n")
print(table(Observe = test$Species, Predit = predictions))
R,
                    'explanations' => [
                        ['title' => 'Charger e1071', 'explanation' => 'e1071 fournit naiveBayes ; pour des variables numériques, il utilise une loi normale par variable et par classe.', 'line_start' => 1, 'line_end' => 1],
                        ['title' => 'Découper de façon stratifiée', 'explanation' => '75 % des fleurs de chaque espèce vont à l’entraînement ; set.seed rend le tirage reproductible.', 'line_start' => 3, 'line_end' => 8],
                        ['title' => 'Entraîner et prédire', 'explanation' => 'naiveBayes estime les fréquences des classes, puis la moyenne et l’écart-type de chaque mesure par classe. predict renvoie la classe la plus probable.', 'line_start' => 10, 'line_end' => 11],
                        ['title' => 'Lire les paramètres et les probabilités', 'explanation' => 'tables contient une table par variable : première colonne = moyenne, deuxième = écart-type. type = "raw" renvoie les probabilités ; les lignes 1, 14 et 27 du test correspondent à une fleur de chaque espèce.', 'line_start' => 13, 'line_end' => 16],
                        ['title' => 'Évaluer', 'explanation' => 'La moyenne des égalités donne l’exactitude et table la matrice de confusion.', 'line_start' => 17, 'line_end' => 18],
                    ],
                    'parameters' => [
                        ['name' => 'laplace', 'role' => 'Lissage de Laplace ajouté aux comptages des variables qualitatives.', 'effect_if_increased' => 'Évite les probabilités nulles pour une modalité absente d’une classe ; sans effet sur les variables numériques d’Iris.', 'starting_value' => '0 ici, 1 avec des variables qualitatives'],
                        ['name' => 'type', 'role' => 'Forme de la prédiction : "class" (par défaut) ou "raw" (probabilités).', 'effect_if_increased' => 'Pas d’ordre : "raw" permet de voir l’hésitation du modèle.', 'starting_value' => '"raw" pour inspecter'],
                        ['name' => 'set.seed', 'role' => 'Graine du découpage.', 'effect_if_increased' => 'Une autre graine change les fleurs du test ; le modèle est déterministe.', 'starting_value' => '42'],
                    ],
                ],
            ],
        ],
    ],
    'links' => [
        ['arbre-decision', 'separation-entrainement-test', 'precedente'],
        ['arbre-decision', 'bagging', 'suivante'],
        ['arbre-decision', 'matrice-confusion-metriques', 'suivante'],
        ['arbre-decision', 'random-forest', 'alternative'],
        ['bagging', 'arbre-decision', 'precedente'],
        ['bagging', 'random-forest', 'suivante'],
        ['bagging', 'gradient-boosting', 'alternative'],
        ['gradient-boosting', 'arbre-decision', 'precedente'],
        ['gradient-boosting', 'xgboost', 'suivante'],
        ['gradient-boosting', 'lightgbm', 'alternative'],
        ['gradient-boosting', 'random-forest', 'alternative'],
        ['xgboost', 'gradient-boosting', 'precedente'],
        ['xgboost', 'recherche-hyperparametres', 'suivante'],
        ['xgboost', 'lightgbm', 'alternative'],
        ['lightgbm', 'gradient-boosting', 'precedente'],
        ['lightgbm', 'recherche-hyperparametres', 'suivante'],
        ['lightgbm', 'xgboost', 'alternative'],
        ['knn', 'mise-a-echelle', 'precedente'],
        ['knn', 'validation-croisee', 'suivante'],
        ['knn', 'svm', 'alternative'],
        ['svm', 'mise-a-echelle', 'precedente'],
        ['svm', 'recherche-hyperparametres', 'suivante'],
        ['svm', 'knn', 'alternative'],
        ['naive-bayes', 'separation-entrainement-test', 'precedente'],
        ['naive-bayes', 'matrice-confusion-metriques', 'suivante'],
        ['naive-bayes', 'regression-logistique', 'alternative'],
    ],
];
