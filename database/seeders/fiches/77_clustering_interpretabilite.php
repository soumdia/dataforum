<?php

// Lot 77 : clustering avancé, réduction de dimension non linéaire, règles d’association, interprétabilité et choix de modèles (code non exécuté).

$partieNonSupervise = 'Partie 10 : Apprentissage non supervisé et réduction de dimension';
$partieEvaluation = 'Partie 11 : Évaluation, validation, optimisation et interprétabilité';

return [
    'taxonomies' => [
        ['type' => 'outil', 'name' => 'scikit-learn-extra', 'slug' => 'outil-scikit-learn-extra'],
        ['type' => 'outil', 'name' => 'mclust (R)', 'slug' => 'outil-mclust'],
        ['type' => 'outil', 'name' => 'kmodes', 'slug' => 'outil-kmodes'],
        ['type' => 'outil', 'name' => 'clustMixType (R)', 'slug' => 'outil-clustmixtype'],
        ['type' => 'outil', 'name' => 'Rtsne (R)', 'slug' => 'outil-rtsne'],
        ['type' => 'outil', 'name' => 'UMAP (umap-learn, uwot)', 'slug' => 'outil-umap'],
        ['type' => 'outil', 'name' => 'mlxtend', 'slug' => 'outil-mlxtend'],
        ['type' => 'outil', 'name' => 'arules (R)', 'slug' => 'outil-arules'],
        ['type' => 'outil', 'name' => 'LIME', 'slug' => 'outil-lime'],
        ['type' => 'outil', 'name' => 'iml (R)', 'slug' => 'outil-iml'],
    ],
    'fiches' => [
        // 1. Choisir une méthode de clustering.
        [
            'slug' => 'choisir-methode-clustering',
            'title' => 'Choisir une méthode de clustering selon la forme des groupes',
            'level' => 'debutant',
            'summary' => 'Comparer K-means, CAH, DBSCAN et mélanges gaussiens sur des groupes ronds, étirés ou courbes pour choisir la méthode adaptée à vos données.',
            'principle' => 'Chaque méthode de clustering (regroupement non supervisé) fait une hypothèse implicite sur la forme des groupes. K-means et la CAH de Ward cherchent des groupes ronds, de tailles voisines, autour d’un centre. Un mélange gaussien (GMM) accepte des groupes en ellipses, orientés et de tailles différentes. DBSCAN suit les zones denses, quelle que soit leur forme, et met à part les points isolés comme du bruit. La CAH à lien simple relie les points de proche en proche : elle suit les formes allongées mais enchaîne facilement deux groupes reliés par quelques points. Pour choisir, le plus sûr est de tester plusieurs méthodes sur des données dont on connaît les groupes, puis sur les vôtres, et de comparer les partitions. L’indice de Rand ajusté (ARI) mesure l’accord entre deux partitions : 1 pour un accord parfait, environ 0 pour un accord dû au hasard.',
            'when_to_use' => [
                'Vous démarrez une segmentation et ne savez pas quelle méthode convient à vos données.',
                'Vous voulez justifier dans un rapport le choix de K-means plutôt que DBSCAN ou un mélange gaussien.',
                'Vous soupçonnez des groupes allongés, imbriqués ou des points isolés.',
            ],
            'when_to_avoid' => [
                'Vous avez des milliers de variables : réduisez d’abord la dimension (ACP), sinon les distances perdent leur sens.',
                'Vos variables sont qualitatives ou mixtes : utilisez plutôt k-modes, k-prototypes ou PAM avec la distance de Gower.',
                'Vous avez des centaines de milliers de points : la CAH devient trop lente, préférez K-means ou DBSCAN.',
            ],
            'result_reading' => 'Le programme affiche trois blocs, un par jeu de données (ronds, étirés, lunes), avec une ligne par méthode : l’ARI et le nombre de points classés en bruit. Attendez-vous au schéma suivant. Sur les groupes ronds, K-means, Ward et le GMM ont un ARI proche de 1 ; le lien simple peut chuter s’il enchaîne deux groupes. Sur les groupes étirés, K-means et Ward baissent nettement, alors que le GMM à covariance complète reste élevé. Sur les demi-lunes, DBSCAN et le lien simple approchent 1, tandis que K-means, Ward et le GMM coupent chaque lune en deux (ARI nettement plus bas). Le bruit n’est non nul que pour DBSCAN ; s’il dépasse quelques pour cent des points, eps est trop petit. Si DBSCAN renvoie un seul groupe, eps est trop grand.',
            'report_sentence' => null,
            'common_errors' => [
                'Appliquer K-means par habitude sans regarder la forme des groupes (un nuage de points ou une ACP suffit souvent).',
                'Oublier de standardiser les variables : la variable de plus grande échelle décide seule des distances.',
                'Comparer les méthodes avec un ARI sur des données réelles sans vraie partition : il faut alors des indices internes (silhouette) et la stabilité.',
                'Garder les mêmes réglages de DBSCAN (eps) d’un jeu à l’autre : eps dépend de l’échelle et de la densité des données.',
            ],
            'program_part' => $partieNonSupervise,
            'visualization' => 'k-means',
            'taxonomies' => ['objectif-segmentation', 'domaine-machine-learning', 'etape-entrainer', 'outil-scikit-learn', 'outil-dbscan', 'outil-mclust', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'executed' => false,
                    'libraries' => ['numpy', 'scikit-learn'],
                    'target_versions' => ['Python 3.13', 'NumPy 2.4', 'scikit-learn 1.9'],
                    'code' => <<<'PY'
import numpy as np
from sklearn.cluster import DBSCAN, AgglomerativeClustering, KMeans
from sklearn.datasets import make_blobs, make_moons
from sklearn.metrics import adjusted_rand_score
from sklearn.mixture import GaussianMixture
from sklearn.preprocessing import StandardScaler

# Trois jeux synthétiques : groupes ronds, groupes étirés, demi-lunes.
X_ronds, y_ronds = make_blobs(n_samples=300, centers=3, cluster_std=0.8, random_state=42)
X_etires = X_ronds @ np.array([[0.6, -0.6], [-0.4, 0.8]])  # Mêmes groupes, étirés en ellipses.
X_lunes, y_lunes = make_moons(n_samples=300, noise=0.06, random_state=42)
jeux = {"ronds": (X_ronds, y_ronds), "etires": (X_etires, y_ronds), "lunes": (X_lunes, y_lunes)}

for nom, (X, vrai) in jeux.items():
    X = StandardScaler().fit_transform(X)  # Mêmes unités sur les deux axes.
    k = len(np.unique(vrai))
    methodes = {
        "K-means": KMeans(n_clusters=k, n_init=10, random_state=42),
        "CAH (Ward)": AgglomerativeClustering(n_clusters=k, linkage="ward"),
        "CAH (lien simple)": AgglomerativeClustering(n_clusters=k, linkage="single"),
        "DBSCAN": DBSCAN(eps=0.3, min_samples=5),
        "GMM": GaussianMixture(n_components=k, covariance_type="full", random_state=42),
    }
    print(f"--- Groupes {nom} ---")
    for nom_methode, modele in methodes.items():
        groupes = modele.fit_predict(X)
        ari = adjusted_rand_score(vrai, groupes)
        n_bruit = np.sum(groupes == -1)  # DBSCAN code le bruit par -1.
        print(f"{nom_methode:<18} ARI = {ari:.2f}  bruit = {n_bruit}")
PY,
                    'explanations' => [
                        ['title' => 'Importer les méthodes', 'explanation' => 'On importe les quatre familles comparées : K-means, la CAH (AgglomerativeClustering), DBSCAN et le mélange gaussien (GaussianMixture). adjusted_rand_score mesure l’accord avec les vrais groupes ; StandardScaler met les variables à la même échelle.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Fabriquer trois situations typiques', 'explanation' => 'make_blobs crée trois groupes ronds. Multiplier ces points par une matrice 2 x 2 les étire en ellipses inclinées, sans changer les groupes. make_moons crée deux demi-lunes imbriquées. Le dictionnaire jeux associe à chaque jeu ses points et ses vrais groupes, qui servent seulement à juger les méthodes.', 'line_start' => 8, 'line_end' => 12],
                        ['title' => 'Standardiser et fixer le nombre de groupes', 'explanation' => 'Pour chaque jeu, les deux variables sont centrées réduites, sinon l’axe le plus étalé dominerait les distances. k est le vrai nombre de groupes, donné aux méthodes qui en ont besoin. Dans un vrai projet, k se choisit avec la silhouette ou le BIC.', 'line_start' => 14, 'line_end' => 16],
                        ['title' => 'Déclarer les cinq méthodes', 'explanation' => 'Chaque méthode reçoit ses réglages. Ward et le lien simple sont deux CAH qui ne diffèrent que par la façon de mesurer la distance entre groupes. DBSCAN ne reçoit pas k : le nombre de groupes découle de eps et min_samples. Le GMM à covariance complète peut représenter des ellipses orientées.', 'line_start' => 17, 'line_end' => 23],
                        ['title' => 'Ajuster et comparer', 'explanation' => 'fit_predict ajuste chaque méthode et renvoie le groupe de chaque point. L’ARI compare ce découpage aux vrais groupes, sans tenir compte des numéros (le groupe 0 de l’un peut être le groupe 2 de l’autre). On compte aussi les points étiquetés -1, c’est-à-dire le bruit de DBSCAN.', 'line_start' => 24, 'line_end' => 29],
                    ],
                    'parameters' => [
                        ['name' => 'cluster_std (make_blobs)', 'role' => 'Dispersion de chaque groupe rond autour de son centre.', 'effect_if_increased' => 'Les groupes se chevauchent et toutes les méthodes perdent en ARI.', 'starting_value' => '0.8'],
                        ['name' => 'linkage', 'role' => 'Règle de fusion de la CAH : ward (groupes compacts) ou single (plus proche voisin).', 'effect_if_increased' => 'Passer de ward à single permet de suivre des formes allongées, au risque d’effet de chaîne.', 'starting_value' => 'ward'],
                        ['name' => 'eps', 'role' => 'Rayon du voisinage de DBSCAN, en unités standardisées.', 'effect_if_increased' => 'Moins de bruit, puis fusion de groupes distincts.', 'starting_value' => '0.3 sur données standardisées'],
                        ['name' => 'min_samples', 'role' => 'Nombre minimal de points dans le voisinage d’un point cœur.', 'effect_if_increased' => 'Densité exigée plus forte : plus de points classés en bruit.', 'starting_value' => '5'],
                        ['name' => 'covariance_type', 'role' => 'Forme autorisée des composantes du GMM.', 'effect_if_increased' => 'De spherical à full, le modèle s’adapte à des ellipses orientées mais estime plus de paramètres.', 'starting_value' => 'full'],
                    ],
                ],
                [
                    'slug' => 'r-dbscan-mclust',
                    'language' => 'r',
                    'executed' => false,
                    'libraries' => ['dbscan', 'mclust'],
                    'target_versions' => ['R 4.5', 'dbscan 1.2', 'mclust 6.1'],
                    'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(dbscan)
  library(mclust)
})
set.seed(42)

# Trois groupes ronds de 100 points, les mêmes étirés, puis deux demi-lunes.
centres <- matrix(c(0, 0, 4, 0, 2, 3.5), ncol = 2, byrow = TRUE)
vrai_ronds <- rep(1:3, each = 100)
X_ronds <- centres[vrai_ronds, ] + matrix(rnorm(600, sd = 0.8), ncol = 2)
X_etires <- X_ronds %*% matrix(c(0.6, -0.4, -0.6, 0.8), ncol = 2)
angle <- runif(300, 0, pi)
vrai_lunes <- rep(1:2, each = 150)
X_lunes <- cbind(ifelse(vrai_lunes == 1, cos(angle), 1 - cos(angle)),
                 ifelse(vrai_lunes == 1, sin(angle), 0.5 - sin(angle))) +
  matrix(rnorm(600, sd = 0.06), ncol = 2)
jeux <- list(ronds = list(X_ronds, vrai_ronds), etires = list(X_etires, vrai_ronds),
             lunes = list(X_lunes, vrai_lunes))

for (nom in names(jeux)) {
  X <- scale(jeux[[nom]][[1]])
  vrai <- jeux[[nom]][[2]]
  k <- length(unique(vrai))
  groupes <- list(
    "K-means" = kmeans(X, centers = k, nstart = 10)$cluster,
    "CAH (Ward)" = cutree(hclust(dist(X), method = "ward.D2"), k = k),
    "CAH (lien simple)" = cutree(hclust(dist(X), method = "single"), k = k),
    "DBSCAN" = dbscan(X, eps = 0.3, minPts = 5)$cluster,
    "GMM" = Mclust(X, G = k, verbose = FALSE)$classification
  )
  cat("--- Groupes", nom, "---\n")
  for (m in names(groupes)) {
    cat(sprintf("%-18s ARI = %.2f  bruit = %d\n", m,
                adjustedRandIndex(vrai, groupes[[m]]), sum(groupes[[m]] == 0)))
  }
}
RCODE,
                    'explanations' => [
                        ['title' => 'Charger les packages', 'explanation' => 'dbscan fournit la fonction dbscan ; mclust fournit les mélanges gaussiens (Mclust) et l’indice de Rand ajusté (adjustedRandIndex). K-means et la CAH sont dans R de base. La graine rend les tirages reproductibles.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Groupes ronds et étirés', 'explanation' => 'On place trois centres et on tire 100 points gaussiens autour de chacun. Le produit matriciel %*% étire ces mêmes points en ellipses inclinées : les groupes restent identiques, seule leur forme change.', 'line_start' => 7, 'line_end' => 11],
                        ['title' => 'Deux demi-lunes', 'explanation' => 'Un angle tiré entre 0 et pi trace un demi-cercle ; la seconde lune est retournée et décalée, comme dans make_moons de Python. Un petit bruit gaussien épaissit les lunes. La liste jeux regroupe les trois situations avec leurs vrais groupes.', 'line_start' => 12, 'line_end' => 18],
                        ['title' => 'Appliquer les cinq méthodes', 'explanation' => 'Pour chaque jeu, scale standardise les variables. kmeans, hclust puis cutree (Ward et lien simple), dbscan et Mclust renvoient chacun un vecteur de groupes. Mclust reçoit G = k et choisit lui-même la forme des covariances par le BIC.', 'line_start' => 20, 'line_end' => 30],
                        ['title' => 'Afficher l’accord avec la vérité', 'explanation' => 'adjustedRandIndex compare chaque partition aux vrais groupes. dbscan code le bruit par 0 : on compte ces points. Les autres méthodes n’ont jamais de groupe 0, leur bruit vaut donc 0.', 'line_start' => 31, 'line_end' => 36],
                    ],
                    'parameters' => [
                        ['name' => 'method (hclust)', 'role' => 'Règle de fusion de la CAH : ward.D2 ou single.', 'effect_if_increased' => 'single suit les formes allongées, ward.D2 produit des groupes compacts.', 'starting_value' => 'ward.D2'],
                        ['name' => 'eps', 'role' => 'Rayon du voisinage de DBSCAN.', 'effect_if_increased' => 'Moins de bruit, puis fusion des groupes.', 'starting_value' => '0.3 sur données standardisées'],
                        ['name' => 'minPts', 'role' => 'Nombre minimal de points dans le voisinage d’un point cœur.', 'effect_if_increased' => 'Plus de points classés en bruit.', 'starting_value' => '5'],
                        ['name' => 'G (Mclust)', 'role' => 'Nombre de composantes du mélange.', 'effect_if_increased' => 'Plus de composantes : un groupe réel peut être découpé en plusieurs gaussiennes.', 'starting_value' => 'k, ou laisser Mclust choisir entre 1 et 9'],
                        ['name' => 'nstart', 'role' => 'Nombre de départs aléatoires de K-means.', 'effect_if_increased' => 'Résultat plus stable.', 'starting_value' => '10'],
                    ],
                ],
            ],
        ],

        // 2. K-médoïdes et distance de Gower.
        [
            'slug' => 'k-medoides-gower',
            'title' => 'K-médoïdes (PAM) et distance de Gower pour données mixtes',
            'level' => 'intermediaire',
            'summary' => 'Segmenter des individus décrits par des variables numériques et qualitatives avec la distance de Gower et l’algorithme PAM, dont les centres sont des individus réels.',
            'principle' => 'K-means résume chaque groupe par une moyenne, ce qui n’a pas de sens pour une variable qualitative (la moyenne de « web » et « magasin » n’existe pas). Les K-médoïdes résument chaque groupe par un médoïde : l’individu réel du groupe dont la distance totale aux autres membres est la plus petite. L’algorithme PAM (Partitioning Around Medoids) choisit k médoïdes, affecte chaque individu au plus proche, puis essaie d’échanger un médoïde contre un autre individu tant que cela réduit la distance totale. Comme il ne demande qu’une matrice de distances, on peut lui donner la distance de Gower. Celle-ci calcule une distance entre 0 et 1 pour chaque variable (écart divisé par l’étendue pour une variable numérique, 0 ou 1 selon l’égalité pour une variable qualitative), puis en fait la moyenne. PAM est aussi plus robuste aux valeurs aberrantes que K-means, car un médoïde ne se déplace pas vers un point extrême.',
            'when_to_use' => [
                'Vos individus sont décrits à la fois par des nombres (âge, revenu) et des catégories (canal, abonnement).',
                'Vous voulez présenter chaque groupe par un individu réel et représentatif, plus parlant qu’une moyenne.',
                'Vos données contiennent des valeurs extrêmes qui tireraient les centres de K-means.',
            ],
            'when_to_avoid' => [
                'Vous avez plus de quelques dizaines de milliers d’individus : la matrice de distances (n x n) devient trop lourde ; utilisez CLARA ou k-prototypes.',
                'Toutes vos variables sont numériques et les groupes sont ronds : K-means est plus rapide pour un résultat proche.',
                'Une variable qualitative a des dizaines de modalités rares : elle sépare presque tout le monde et domine la distance.',
            ],
            'result_reading' => 'Vous voyez d’abord la silhouette moyenne pour k de 2 à 6 : une valeur entre 0,25 et 0,5 est courante sur des données mixtes, au-dessus de 0,5 la structure est nette, en dessous de 0,2 elle est faible. Ici les clients sont simulés sans structure forte, attendez-vous donc à des silhouettes modestes : c’est le signe honnête qu’il n’y a pas de groupes marqués. Ensuite s’affichent les trois médoïdes, un client réel par groupe : lisez-les comme des portraits types (par exemple « client du web, non abonné, 35 ans »). Le tableau des moyennes par groupe et le tableau des proportions de canal par groupe montrent ce qui distingue les groupes ; avec Gower, les variables qualitatives pèsent souvent beaucoup, et un groupe peut correspondre presque exactement à une modalité.',
            'report_sentence' => 'Les 200 clients ont été segmentés par la méthode PAM (k = 3) sur une distance de Gower combinant âge, revenu, canal d’achat et abonnement ; la silhouette moyenne de la partition retenue est de [valeur].',
            'common_errors' => [
                'Calculer une distance euclidienne sur des variables qualitatives codées 1, 2, 3 : l’ordre et les écarts entre codes n’ont aucun sens.',
                'Oublier que Gower donne le même poids à chaque variable : une variable binaire sépare d’un écart de 1, une variable numérique rarement autant.',
                'Interpréter le médoïde comme une moyenne : c’est un individu réel, choisi pour sa position centrale.',
                'Lancer PAM sur des centaines de milliers de lignes : la matrice de distances ne tient pas en mémoire.',
            ],
            'program_part' => $partieNonSupervise,
            'visualization' => null,
            'taxonomies' => ['objectif-segmentation', 'domaine-machine-learning', 'etape-entrainer', 'outil-scikit-learn-extra', 'outil-scikit-learn', 'outil-cluster'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn-extra',
                    'language' => 'python',
                    'executed' => false,
                    'libraries' => ['numpy', 'pandas', 'scikit-learn', 'scikit-learn-extra'],
                    'target_versions' => ['Python 3.11', 'NumPy 1.26', 'pandas 2.2', 'scikit-learn 1.5', 'scikit-learn-extra 0.3'],
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from sklearn.metrics import silhouette_score
from sklearn_extra.cluster import KMedoids

rng = np.random.default_rng(42)
n = 200
clients = pd.DataFrame({
    "age": rng.integers(18, 75, n),
    "revenu": rng.normal(2500, 800, n).round(),
    "canal": rng.choice(["magasin", "web", "telephone"], n),
    "abonne": rng.choice(["oui", "non"], n, p=[0.3, 0.7]),
})

def distance_gower(df):
    """Moyenne, sur les variables, de distances comprises entre 0 et 1."""
    total = np.zeros((len(df), len(df)))
    for col in df.columns:
        x = df[col].to_numpy()
        if pd.api.types.is_numeric_dtype(df[col]):
            total += np.abs(x[:, None] - x[None, :]) / (x.max() - x.min())
        else:
            total += (x[:, None] != x[None, :]).astype(float)
    return total / df.shape[1]

D = distance_gower(clients)  # Matrice 200 x 200.
for k in range(2, 7):
    g = KMedoids(n_clusters=k, metric="precomputed", method="pam", init="build").fit_predict(D)
    print(f"k = {k} : silhouette moyenne = {silhouette_score(D, g, metric='precomputed'):.3f}")

pam = KMedoids(n_clusters=3, metric="precomputed", method="pam", init="build").fit(D)
print("Clients médoïdes (un client réel par groupe) :")
print(clients.iloc[pam.medoid_indices_])
clients["groupe"] = pam.labels_
print(clients.groupby("groupe").agg(effectif=("age", "size"), age_moyen=("age", "mean"),
                                    revenu_moyen=("revenu", "mean")).round(0))
print(pd.crosstab(clients["groupe"], clients["canal"], normalize="index").round(2))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'KMedoids vient de scikit-learn-extra, un complément de scikit-learn à installer à part (pip install scikit-learn-extra). Ce paquet n’est plus très actif : visez un environnement avec NumPy 1.x si l’installation échoue. silhouette_score servira à choisir k.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Simuler des clients mixtes', 'explanation' => 'Deux variables numériques (âge, revenu) et deux qualitatives (canal d’achat, abonnement), tirées avec une graine fixe. Dans un vrai projet, vous liriez votre fichier clients avec pd.read_csv.', 'line_start' => 6, 'line_end' => 13],
                        ['title' => 'Écrire la distance de Gower', 'explanation' => 'Pour chaque variable, on calcule une matrice n x n de distances entre 0 et 1. Variable numérique : écart absolu divisé par l’étendue (max - min). Variable qualitative : 1 si les modalités diffèrent, 0 sinon. La distance de Gower est la moyenne de ces matrices. Le paquet gower fait le même calcul, mais l’écrire montre ce qui se passe.', 'line_start' => 15, 'line_end' => 24],
                        ['title' => 'Choisir k avec la silhouette', 'explanation' => 'metric="precomputed" indique à KMedoids que D est déjà une matrice de distances. On essaie k de 2 à 6 et on affiche la silhouette moyenne, calculée elle aussi sur D.', 'line_start' => 26, 'line_end' => 29],
                        ['title' => 'Ajuster PAM et décrire les groupes', 'explanation' => 'Le modèle final à 3 groupes donne medoid_indices_, les positions des clients médoïdes, que l’on affiche comme portraits types. labels_ donne le groupe de chaque client ; on décrit ensuite les groupes par l’effectif, les moyennes numériques et la répartition des canaux.', 'line_start' => 31, 'line_end' => 37],
                    ],
                    'parameters' => [
                        ['name' => 'n_clusters', 'role' => 'Nombre de groupes (de médoïdes).', 'effect_if_increased' => 'Groupes plus petits et plus homogènes, mais plus difficiles à décrire.', 'starting_value' => 'Le k de meilleure silhouette, ici testé de 2 à 6'],
                        ['name' => 'metric="precomputed"', 'role' => 'Indique que l’on fournit directement la matrice de distances.', 'effect_if_increased' => 'Sans lui, KMedoids recalculerait une distance euclidienne sur les données brutes.', 'starting_value' => 'precomputed'],
                        ['name' => 'method', 'role' => 'Algorithme : pam (échanges exhaustifs, plus précis) ou alternate (plus rapide, proche de K-means).', 'effect_if_increased' => 'pam est plus lent mais trouve de meilleurs médoïdes.', 'starting_value' => 'pam'],
                        ['name' => 'init', 'role' => 'Choix des médoïdes de départ ; build est l’initialisation gloutonne et déterministe de PAM.', 'effect_if_increased' => 'random ou k-medoids++ introduisent du hasard (fixer alors random_state).', 'starting_value' => 'build'],
                    ],
                ],
                [
                    'slug' => 'r-cluster',
                    'language' => 'r',
                    'executed' => false,
                    'libraries' => ['cluster'],
                    'target_versions' => ['R 4.5', 'cluster 2.1.8'],
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(cluster))
set.seed(42)

n <- 200
clients <- data.frame(
  age = sample(18:74, n, replace = TRUE),
  revenu = round(rnorm(n, 2500, 800)),
  canal = factor(sample(c("magasin", "web", "telephone"), n, replace = TRUE)),
  abonne = factor(sample(c("oui", "non"), n, replace = TRUE, prob = c(0.3, 0.7)))
)

# Distance de Gower : chaque variable contribue entre 0 et 1, puis on fait la moyenne.
D <- daisy(clients, metric = "gower")

for (k in 2:6) {
  ajustement <- pam(D, k = k, diss = TRUE)
  cat("k =", k, ": silhouette moyenne =", round(ajustement$silinfo$avg.width, 3), "\n")
}

pam3 <- pam(D, k = 3, diss = TRUE)
cat("Clients médoïdes (un client réel par groupe) :\n")
print(clients[pam3$id.med, ])
clients$groupe <- pam3$clustering
print(aggregate(cbind(age, revenu) ~ groupe, data = clients, FUN = function(x) round(mean(x))))
print(round(prop.table(table(groupe = clients$groupe, canal = clients$canal), 1), 2))
RCODE,
                    'explanations' => [
                        ['title' => 'Charger cluster', 'explanation' => 'Le package cluster, livré avec R, contient daisy (distances, dont Gower) et pam (K-médoïdes).', 'line_start' => 1, 'line_end' => 2],
                        ['title' => 'Simuler des clients mixtes', 'explanation' => 'Les variables qualitatives doivent être des facteurs : c’est ainsi que daisy sait qu’il faut les comparer par égalité et non par écart numérique.', 'line_start' => 4, 'line_end' => 10],
                        ['title' => 'Calculer la distance de Gower', 'explanation' => 'daisy avec metric = "gower" traite chaque colonne selon son type : écart divisé par l’étendue pour les nombres, 0 ou 1 pour les facteurs, puis moyenne. Le résultat est un objet dist.', 'line_start' => 12, 'line_end' => 13],
                        ['title' => 'Choisir k', 'explanation' => 'diss = TRUE dit à pam que D est une dissimilarité. pam calcule directement la silhouette moyenne, rangée dans silinfo$avg.width.', 'line_start' => 15, 'line_end' => 18],
                        ['title' => 'Décrire les groupes', 'explanation' => 'id.med donne les lignes des médoïdes, affichées comme portraits types. clustering donne le groupe de chaque client. aggregate calcule l’âge et le revenu moyens par groupe ; prop.table(…, 1) donne la répartition des canaux dans chaque groupe (lignes à 100 %).', 'line_start' => 20, 'line_end' => 25],
                    ],
                    'parameters' => [
                        ['name' => 'metric = "gower"', 'role' => 'Choisit la distance de Gower dans daisy.', 'effect_if_increased' => 'Avec "euclidean", daisy refuserait les facteurs ou les traiterait mal.', 'starting_value' => 'gower'],
                        ['name' => 'k', 'role' => 'Nombre de médoïdes.', 'effect_if_increased' => 'Groupes plus fins, silhouette souvent plus basse au-delà du bon nombre.', 'starting_value' => 'Le k de meilleure silhouette'],
                        ['name' => 'diss = TRUE', 'role' => 'Indique que l’on fournit une matrice de distances.', 'effect_if_increased' => 'Sans lui, pam calculerait une distance euclidienne sur un tableau numérique.', 'starting_value' => 'TRUE'],
                        ['name' => 'type (daisy)', 'role' => 'Argument facultatif pour préciser des variables ordinales, asymétriques ou à transformer en log.', 'effect_if_increased' => 'Mieux renseigné, il rend la distance plus fidèle au sens des variables.', 'starting_value' => 'Non précisé ici'],
                    ],
                ],
            ],
        ],

        // 3. Mélanges gaussiens et EM.
        [
            'slug' => 'melanges-gaussiens-em',
            'title' => 'Mélanges gaussiens (GMM) et algorithme EM',
            'level' => 'intermediaire',
            'summary' => 'Modéliser les données comme un mélange de lois normales, choisir le nombre de composantes avec le BIC et obtenir pour chaque individu une probabilité d’appartenance.',
            'principle' => 'Un modèle de mélange gaussien (GMM, Gaussian Mixture Model) suppose que les données proviennent de k groupes, chacun suivant une loi normale avec sa propre moyenne, sa propre matrice de covariance (forme et orientation de l’ellipse) et son poids (part des individus). Les paramètres s’estiment avec l’algorithme EM (Expectation-Maximization). Étape E : avec les paramètres actuels, on calcule pour chaque individu la probabilité d’appartenir à chaque composante. Étape M : on recalcule moyennes, covariances et poids en pondérant chaque individu par ces probabilités. On répète jusqu’à ce que la vraisemblance ne progresse plus. Contrairement à K-means, l’affectation est « douce » : un individu entre deux groupes reçoit par exemple 55 % et 45 %. Le nombre de composantes et la forme des covariances se choisissent avec un critère d’information comme le BIC, qui pénalise les modèles trop riches.',
            'when_to_use' => [
                'Les groupes ont des formes elliptiques, des tailles ou des orientations différentes.',
                'Vous voulez une probabilité d’appartenance, par exemple pour repérer les individus ambigus.',
                'Vous voulez choisir le nombre de groupes avec un critère statistique (BIC) plutôt qu’à l’œil.',
            ],
            'when_to_avoid' => [
                'Les groupes ont des formes courbes ou non convexes (demi-lunes) : une gaussienne ne les décrit pas, préférez DBSCAN.',
                'Vous avez beaucoup de variables et peu d’individus : les matrices de covariance complètes sont mal estimées (restreignez à diag ou spherical).',
                'Les variables sont qualitatives : le modèle gaussien ne s’applique pas.',
            ],
            'result_reading' => 'Le premier tableau donne le BIC pour chaque nombre de composantes (lignes) et chaque forme de covariance (colonnes). En Python, le meilleur modèle a le plus petit BIC ; dans mclust, le BIC est défini avec le signe opposé et le meilleur a la plus grande valeur. Sur l’iris, ne soyez pas surpris si le BIC préfère 2 composantes : versicolor et virginica se chevauchent, et le critère ne voit pas forcément trois groupes. On impose ensuite 3 composantes : la convergence de EM doit être signalée (True, ou un message sans avertissement en R) en quelques dizaines d’itérations au plus. Le tableau croisé espèces x groupes doit montrer setosa isolée dans un seul groupe et quelques confusions entre versicolor et virginica. Le nombre de fleurs à faible certitude (ou forte incertitude en R) désigne les individus à la frontière : ce sont eux qu’il faut examiner. Des poids proches de 1/3 indiquent des composantes de taille comparable.',
            'report_sentence' => 'Un mélange de 3 gaussiennes à covariances libres, estimé par l’algorithme EM sur les quatre mesures standardisées, retrouve [n] fleurs sur 150 dans le groupe correspondant à leur espèce ; [m] fleurs ont une probabilité d’appartenance inférieure à 0,9.',
            'common_errors' => [
                'Confondre le sens du BIC entre scikit-learn (à minimiser) et mclust (à maximiser).',
                'Lancer EM une seule fois : il peut converger vers un optimum local ; utilisez plusieurs initialisations (n_init).',
                'Interpréter le numéro des composantes comme un ordre : il est arbitraire et change d’une exécution à l’autre.',
                'Ignorer un avertissement de non-convergence ou une covariance singulière (une composante qui « s’effondre » sur quelques points).',
            ],
            'program_part' => $partieNonSupervise,
            'visualization' => null,
            'taxonomies' => ['objectif-segmentation', 'domaine-machine-learning', 'etape-entrainer', 'outil-scikit-learn', 'outil-mclust'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'executed' => false,
                    'libraries' => ['pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.13', 'pandas 3.0', 'scikit-learn 1.9'],
                    'code' => <<<'PY'
import pandas as pd
from sklearn.mixture import GaussianMixture
from sklearn.preprocessing import StandardScaler

iris = pd.read_csv("iris.csv")
X = StandardScaler().fit_transform(iris.drop(columns="espece"))

# Nombre de composantes et forme des covariances, comparés par le BIC (plus petit = meilleur).
resultats = []
for cov in ["spherical", "diag", "tied", "full"]:
    for k in range(1, 7):
        gmm = GaussianMixture(n_components=k, covariance_type=cov, n_init=5, random_state=42).fit(X)
        resultats.append({"covariance": cov, "k": k, "bic": gmm.bic(X)})
resultats = pd.DataFrame(resultats)
print(resultats.pivot(index="k", columns="covariance", values="bic").round(1))
meilleur = resultats.loc[resultats["bic"].idxmin()]
print("Plus petit BIC :", meilleur["covariance"], "avec k =", meilleur["k"])

# On retient 3 composantes (les 3 espèces) pour l'illustration.
gmm = GaussianMixture(n_components=3, covariance_type="full", n_init=5, random_state=42).fit(X)
print("EM a convergé :", gmm.converged_, "en", gmm.n_iter_, "itérations")
print("Poids des composantes :", gmm.weights_.round(3))
proba = gmm.predict_proba(X)  # Une probabilité d'appartenance par composante.
iris["groupe"] = proba.argmax(axis=1)
iris["certitude"] = proba.max(axis=1)
print(pd.crosstab(iris["espece"], iris["groupe"]))
print("Fleurs classées avec une certitude < 0,9 :", (iris["certitude"] < 0.9).sum())
PY,
                    'explanations' => [
                        ['title' => 'Charger et standardiser', 'explanation' => 'On lit iris.csv et on garde les quatre mesures, centrées réduites. La colonne espece est mise de côté : elle ne sert qu’à juger le résultat.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Comparer 24 modèles par le BIC', 'explanation' => 'Deux boucles croisent quatre formes de covariance (sphérique, diagonale, commune à toutes les composantes, libre) et 1 à 6 composantes. Chaque modèle est estimé par EM avec 5 initialisations ; gmm.bic(X) renvoie son BIC, qui combine l’ajustement et le nombre de paramètres.', 'line_start' => 8, 'line_end' => 13],
                        ['title' => 'Lire le tableau des BIC', 'explanation' => 'pivot range les BIC en tableau k x covariance pour comparer d’un coup d’œil. idxmin repère la ligne du plus petit BIC, c’est-à-dire le modèle préféré par le critère.', 'line_start' => 14, 'line_end' => 17],
                        ['title' => 'Ajuster le modèle retenu', 'explanation' => 'On impose 3 composantes à covariance libre. converged_ et n_iter_ disent si EM s’est arrêté parce que la vraisemblance ne progressait plus, et en combien d’itérations. weights_ donne la part estimée de chaque composante.', 'line_start' => 19, 'line_end' => 22],
                        ['title' => 'Affectation douce et individus ambigus', 'explanation' => 'predict_proba renvoie, pour chaque fleur, trois probabilités qui somment à 1. Le groupe est celui de plus forte probabilité, et cette probabilité sert de certitude. Le tableau croisé compare groupes et espèces ; on compte enfin les fleurs dont la certitude est sous 0,9.', 'line_start' => 23, 'line_end' => 27],
                    ],
                    'parameters' => [
                        ['name' => 'n_components', 'role' => 'Nombre de gaussiennes du mélange.', 'effect_if_increased' => 'Meilleur ajustement, mais risque de découper un groupe réel ; le BIC finit par se dégrader.', 'starting_value' => 'Celui du meilleur BIC'],
                        ['name' => 'covariance_type', 'role' => 'Forme des ellipses : spherical, diag, tied ou full.', 'effect_if_increased' => 'Vers full, plus de souplesse et plus de paramètres à estimer.', 'starting_value' => 'full si les données sont assez nombreuses'],
                        ['name' => 'n_init', 'role' => 'Nombre d’initialisations de EM ; la meilleure vraisemblance est gardée.', 'effect_if_increased' => 'Moins de risque d’optimum local, calcul plus long.', 'starting_value' => '5 à 10'],
                        ['name' => 'random_state', 'role' => 'Fixe le hasard des initialisations.', 'effect_if_increased' => 'Une autre valeur peut changer la numérotation des groupes.', 'starting_value' => '42'],
                    ],
                ],
                [
                    'slug' => 'r-mclust',
                    'language' => 'r',
                    'executed' => false,
                    'libraries' => ['mclust'],
                    'target_versions' => ['R 4.5', 'mclust 6.1'],
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(mclust))

iris_df <- read.csv("iris.csv")
X <- scale(iris_df[, 1:4])

# 14 formes de covariance x 6 nombres de composantes. Attention : dans mclust, le BIC se MAXIMISE.
bic <- mclustBIC(X, G = 1:6)
print(summary(bic))

modele <- Mclust(X, G = 3, modelNames = "VVV")
print(summary(modele))
cat("Log-vraisemblance finale de EM :", round(modele$loglik, 2), "\n")
cat("Poids des composantes :", round(modele$parameters$pro, 3), "\n")

groupe <- modele$classification
incertitude <- modele$uncertainty  # 1 - probabilité de la composante retenue.
print(table(espece = iris_df$espece, groupe))
cat("Fleurs dont l'incertitude dépasse 0,1 :", sum(incertitude > 0.1), "\n")

png("melanges-gaussiens-em-r.png", width = 770, height = 495, res = 110)
plot(bic)
invisible(dev.off())
RCODE,
                    'explanations' => [
                        ['title' => 'Charger mclust et les données', 'explanation' => 'mclust est la référence en R pour les mélanges gaussiens. On standardise les quatre mesures de l’iris avec scale.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Comparer les modèles par le BIC', 'explanation' => 'mclustBIC essaie 14 formes de covariance, désignées par trois lettres (par exemple VVV : volume, forme et orientation variables), pour G de 1 à 6. summary affiche les trois meilleurs. Dans mclust le BIC est défini au signe près : le plus grand est le meilleur.', 'line_start' => 6, 'line_end' => 8],
                        ['title' => 'Ajuster le modèle à 3 composantes', 'explanation' => 'Mclust estime le mélange par EM avec G = 3 et des covariances libres (VVV). summary donne la log-vraisemblance, le BIC et les effectifs ; loglik et parameters$pro donnent la vraisemblance atteinte et les poids.', 'line_start' => 10, 'line_end' => 13],
                        ['title' => 'Groupes et incertitude', 'explanation' => 'classification donne la composante la plus probable de chaque fleur ; uncertainty vaut 1 moins cette probabilité. Le tableau croisé compare aux espèces, puis on compte les fleurs dont l’incertitude dépasse 0,1.', 'line_start' => 15, 'line_end' => 18],
                        ['title' => 'Tracer les courbes de BIC', 'explanation' => 'plot(bic) trace une courbe par forme de covariance en fonction de G : on y voit où le BIC plafonne. L’image est écrite dans un fichier PNG.', 'line_start' => 20, 'line_end' => 22],
                    ],
                    'parameters' => [
                        ['name' => 'G', 'role' => 'Nombre(s) de composantes testé(s).', 'effect_if_increased' => 'Explorer plus loin coûte du temps ; le BIC choisit.', 'starting_value' => '1:9 (valeur par défaut)'],
                        ['name' => 'modelNames', 'role' => 'Forme des covariances, par exemple EII (sphères identiques) ou VVV (ellipses libres).', 'effect_if_increased' => 'Vers VVV, plus de souplesse et plus de paramètres.', 'starting_value' => 'Laisser mclust choisir, ou VVV'],
                        ['name' => 'seuil d’incertitude', 'role' => 'Limite au-delà de laquelle une fleur est jugée ambiguë.', 'effect_if_increased' => 'Moins de fleurs signalées.', 'starting_value' => '0.1'],
                    ],
                ],
            ],
        ],

        // 4. k-modes et k-prototypes.
        [
            'slug' => 'kmodes-kprototypes',
            'title' => 'Clustering de variables qualitatives : k-modes et k-prototypes',
            'level' => 'intermediaire',
            'summary' => 'Adapter l’idée de K-means aux variables qualitatives (k-modes) et aux données mixtes (k-prototypes), sans passer par une matrice de distances.',
            'principle' => 'K-means ne s’applique pas aux catégories, car on ne peut pas en faire la moyenne. k-modes garde la même logique mais remplace la moyenne par le mode (la modalité la plus fréquente de chaque variable dans le groupe) et la distance euclidienne par le nombre de désaccords : deux individus sont d’autant plus éloignés qu’ils diffèrent sur plus de variables. L’algorithme alterne affectation au mode le plus proche et mise à jour des modes. k-prototypes combine les deux : distance euclidienne sur les variables numériques, désaccords sur les variables qualitatives, ces derniers multipliés par un poids gamma (lambda en R) qui règle l’équilibre entre les deux parts. Ces méthodes passent bien à l’échelle, car elles ne calculent pas de matrice n x n comme PAM avec Gower.',
            'when_to_use' => [
                'Vos données sont des réponses à un questionnaire à choix multiples ou des catégories de produits.',
                'Vous avez des données mixtes et trop d’individus pour une matrice de distances de Gower.',
                'Vous voulez des profils types lisibles (le mode de chaque variable) pour décrire chaque groupe.',
            ],
            'when_to_avoid' => [
                'Les variables qualitatives ont un ordre (petit, moyen, grand) qui compte : le désaccord simple l’ignore.',
                'Vous avez peu de combinaisons distinctes (quelques dizaines) : regardez directement le tableau croisé, ou faites une ACM.',
                'Les variables ont de nombreuses modalités rares : les modes deviennent peu représentatifs.',
            ],
            'result_reading' => 'Pour k-modes, vous voyez d’abord le coût (nombre total de désaccords avec les modes) pour plusieurs valeurs de k : il diminue toujours quand k augmente, cherchez un coude. Le Titanic n’a que 32 combinaisons possibles de ses 4 variables : attendez-vous à un coût qui chute vite puis stagne. Le tableau des modes donne le profil type de chaque groupe (par exemple « équipage, homme, adulte, non ») et la ligne des effectifs dit combien de passagers il regroupe. Pour k-prototypes, la valeur de gamma (ou lambda) indique le poids donné aux désaccords qualitatifs ; les moyennes par groupe et le tableau croisé avec la fidélité montrent ce qui distingue les groupes. Comme les clients sont simulés sans structure, les groupes seront surtout portés par une ou deux variables : c’est attendu.',
            'report_sentence' => null,
            'common_errors' => [
                'Coder les catégories en entiers puis lancer K-means : l’algorithme invente des distances entre modalités.',
                'Oublier de standardiser les variables numériques avant k-prototypes : leur échelle écrase ou gonfle le poids des qualitatives.',
                'Laisser gamma par défaut sans le regarder : il décide de l’équilibre entre parts numérique et qualitative.',
                'Lire les modes comme des moyennes : un mode « homme » signifie seulement que les hommes sont majoritaires dans le groupe.',
            ],
            'program_part' => $partieNonSupervise,
            'visualization' => null,
            'taxonomies' => ['objectif-segmentation', 'domaine-machine-learning', 'etape-entrainer', 'outil-kmodes', 'outil-clustmixtype'],
            'variants' => [
                [
                    'slug' => 'python-kmodes',
                    'language' => 'python',
                    'executed' => false,
                    'libraries' => ['numpy', 'pandas', 'kmodes'],
                    'target_versions' => ['Python 3.12', 'NumPy 2.1', 'pandas 2.2', 'kmodes 0.12'],
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from kmodes.kmodes import KModes
from kmodes.kprototypes import KPrototypes

# 1) Variables toutes qualitatives : k-modes sur le Titanic.
titanic = pd.read_csv("titanic.csv")
for k in range(1, 6):
    km = KModes(n_clusters=k, init="Huang", n_init=5, random_state=42).fit(titanic)
    print(f"k = {k} : coût = {km.cost_:.0f}")  # Total des désaccords avec le mode du groupe.
km = KModes(n_clusters=3, init="Huang", n_init=5, random_state=42).fit(titanic)
print(pd.DataFrame(km.cluster_centroids_, columns=titanic.columns))  # Le mode de chaque groupe.
print(pd.Series(km.labels_).value_counts().sort_index())

# 2) Variables mixtes : k-prototypes sur des clients simulés.
rng = np.random.default_rng(42)
n = 300
clients = pd.DataFrame({
    "age": rng.integers(18, 75, n).astype(float),
    "panier_moyen": rng.gamma(2.0, 30.0, n).round(2),
    "canal": rng.choice(["magasin", "web", "telephone"], n),
    "fidelite": rng.choice(["bronze", "argent", "or"], n, p=[0.6, 0.3, 0.1]),
})
num = ["age", "panier_moyen"]
X = clients.copy()
X[num] = (X[num] - X[num].mean()) / X[num].std()  # Variables numériques centrées réduites.
kp = KPrototypes(n_clusters=3, init="Cao", n_init=5, random_state=42)
clients["groupe"] = kp.fit_predict(X.to_numpy(), categorical=[2, 3])
print("Poids gamma donné aux variables qualitatives :", round(kp.gamma, 3))
print(clients.groupby("groupe")[num].mean().round(1))
print(pd.crosstab(clients["groupe"], clients["fidelite"]))
PY,
                    'explanations' => [
                        ['title' => 'Importer kmodes', 'explanation' => 'Le paquet kmodes (pip install kmodes) fournit KModes et KPrototypes, avec une interface proche de scikit-learn (fit, fit_predict, labels_).', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Choisir k pour k-modes', 'explanation' => 'Le Titanic contient 4 variables qualitatives. Pour k de 1 à 5, on ajuste k-modes et on affiche cost_, la somme des désaccords entre chaque passager et le mode de son groupe. L’initialisation de Huang part des modalités fréquentes.', 'line_start' => 6, 'line_end' => 10],
                        ['title' => 'Lire les modes', 'explanation' => 'Le modèle à 3 groupes donne cluster_centroids_, le mode de chaque variable dans chaque groupe : c’est le profil type. value_counts compte les passagers par groupe.', 'line_start' => 11, 'line_end' => 13],
                        ['title' => 'Simuler des clients mixtes', 'explanation' => 'Deux variables numériques (âge, panier moyen) et deux qualitatives (canal, niveau de fidélité), tirées avec une graine fixe.', 'line_start' => 15, 'line_end' => 23],
                        ['title' => 'Standardiser puis ajuster k-prototypes', 'explanation' => 'On centre et réduit les variables numériques dans une copie, pour que leur part de distance ne dépende pas des unités. categorical=[2, 3] indique les positions des colonnes qualitatives. gamma, estimé par défaut à partir de l’écart-type des variables numériques, pondère les désaccords qualitatifs.', 'line_start' => 24, 'line_end' => 29],
                        ['title' => 'Décrire les groupes', 'explanation' => 'Les moyennes sont calculées sur les données d’origine (en années et en euros), plus lisibles. Le tableau croisé montre la répartition des niveaux de fidélité par groupe.', 'line_start' => 30, 'line_end' => 31],
                    ],
                    'parameters' => [
                        ['name' => 'n_clusters', 'role' => 'Nombre de groupes.', 'effect_if_increased' => 'Le coût baisse toujours ; au-delà du coude, les groupes deviennent artificiels.', 'starting_value' => 'Au coude de la courbe de coût'],
                        ['name' => 'init', 'role' => 'Initialisation des modes : Huang, Cao (déterministe, fondée sur la densité) ou random.', 'effect_if_increased' => 'Cao donne des résultats plus stables que random.', 'starting_value' => 'Huang ou Cao'],
                        ['name' => 'n_init', 'role' => 'Nombre d’initialisations ; la meilleure est gardée.', 'effect_if_increased' => 'Résultat plus stable, calcul plus long.', 'starting_value' => '5 à 10'],
                        ['name' => 'categorical', 'role' => 'Positions des colonnes qualitatives pour k-prototypes.', 'effect_if_increased' => 'Une erreur de position fait traiter une catégorie comme un nombre (ou l’inverse).', 'starting_value' => '[2, 3] ici'],
                        ['name' => 'gamma', 'role' => 'Poids des désaccords qualitatifs face à la distance numérique.', 'effect_if_increased' => 'Les groupes suivent davantage les variables qualitatives.', 'starting_value' => 'None (estimé automatiquement)'],
                    ],
                ],
                [
                    'slug' => 'r-klar-clustmixtype',
                    'language' => 'r',
                    'executed' => false,
                    'libraries' => ['klaR', 'clustMixType'],
                    'target_versions' => ['R 4.5', 'klaR 1.7', 'clustMixType 0.4'],
                    'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(klaR)
  library(clustMixType)
})
set.seed(42)

# 1) Variables toutes qualitatives : k-modes sur le Titanic.
titanic <- read.csv("titanic.csv", stringsAsFactors = TRUE)
for (k in 2:5) {
  km <- kmodes(titanic, modes = k, iter.max = 20)
  cat("k =", k, ": désaccords totaux =", sum(km$withindiff), "\n")
}
km <- kmodes(titanic, modes = 3, iter.max = 20)
print(km$modes)
print(km$size)

# 2) Variables mixtes : k-prototypes sur des clients simulés.
n <- 300
clients <- data.frame(
  age = sample(18:74, n, replace = TRUE),
  panier_moyen = round(rgamma(n, shape = 2, scale = 30), 2),
  canal = factor(sample(c("magasin", "web", "telephone"), n, replace = TRUE)),
  fidelite = factor(sample(c("bronze", "argent", "or"), n, replace = TRUE, prob = c(0.6, 0.3, 0.1)))
)
clients_std <- clients
clients_std[, 1:2] <- scale(clients[, 1:2])
kp <- kproto(clients_std, k = 3, nstart = 5, verbose = FALSE)
cat("Poids lambda donné aux variables qualitatives :", round(kp$lambda, 3), "\n")
clients$groupe <- kp$cluster
print(aggregate(cbind(age, panier_moyen) ~ groupe, data = clients, FUN = mean))
print(table(groupe = clients$groupe, fidelite = clients$fidelite))
RCODE,
                    'explanations' => [
                        ['title' => 'Charger les packages', 'explanation' => 'klaR fournit kmodes pour les variables qualitatives ; clustMixType fournit kproto, l’implémentation de k-prototypes.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Choisir k pour k-modes', 'explanation' => 'Le Titanic est lu avec des facteurs. Pour k de 2 à 5, kmodes part de k passagers tirés au hasard comme modes initiaux ; withindiff donne les désaccords dans chaque groupe, que l’on additionne.', 'line_start' => 7, 'line_end' => 12],
                        ['title' => 'Lire les modes', 'explanation' => 'modes contient le profil type de chaque groupe, size son effectif. Comme le départ est aléatoire, la graine fixe le résultat.', 'line_start' => 13, 'line_end' => 15],
                        ['title' => 'Simuler des clients mixtes', 'explanation' => 'Deux variables numériques et deux facteurs. kproto reconnaît le type de chaque colonne : numérique ou facteur.', 'line_start' => 17, 'line_end' => 24],
                        ['title' => 'Standardiser et ajuster kproto', 'explanation' => 'On standardise les deux colonnes numériques dans une copie. kproto essaie 5 départs (nstart) et estime lambda, le poids des désaccords qualitatifs, à partir des variances.', 'line_start' => 25, 'line_end' => 28],
                        ['title' => 'Décrire les groupes', 'explanation' => 'Les groupes sont recopiés sur les données d’origine ; aggregate donne âge et panier moyens par groupe, table la répartition des niveaux de fidélité.', 'line_start' => 29, 'line_end' => 31],
                    ],
                    'parameters' => [
                        ['name' => 'modes', 'role' => 'Nombre de groupes (ou modes initiaux fournis).', 'effect_if_increased' => 'Moins de désaccords, groupes plus petits et moins interprétables.', 'starting_value' => 'Au coude de la courbe'],
                        ['name' => 'iter.max', 'role' => 'Nombre maximal d’itérations de kmodes.', 'effect_if_increased' => 'Laisse converger les cas difficiles.', 'starting_value' => '10 à 20'],
                        ['name' => 'k (kproto)', 'role' => 'Nombre de groupes de k-prototypes.', 'effect_if_increased' => 'Groupes plus fins.', 'starting_value' => '3'],
                        ['name' => 'nstart', 'role' => 'Nombre de départs aléatoires de kproto.', 'effect_if_increased' => 'Solution plus stable.', 'starting_value' => '5'],
                        ['name' => 'lambda', 'role' => 'Poids des désaccords qualitatifs, estimé si non fourni.', 'effect_if_increased' => 'Les groupes suivent davantage les facteurs.', 'starting_value' => 'Estimé automatiquement'],
                    ],
                ],
            ],
        ],

        // 5. t-SNE.
        [
            'slug' => 'tsne-pieges',
            'title' => 't-SNE et ses pièges d’interprétation',
            'level' => 'intermediaire',
            'summary' => 'Représenter des données de grande dimension sur une carte 2D qui conserve les voisinages, en sachant ce que la carte ne montre pas.',
            'principle' => 't-SNE (t-distributed Stochastic Neighbor Embedding) place chaque individu sur une carte en deux dimensions de façon que les voisins proches dans l’espace d’origine restent voisins sur la carte. Il transforme les distances d’origine en probabilités de voisinage, puis déplace les points de la carte pour que leurs propres probabilités de voisinage ressemblent le plus possible aux premières (minimisation de la divergence de Kullback-Leibler). La perplexité règle la taille du voisinage pris en compte, à peu près le nombre de voisins effectifs. t-SNE conserve très bien la structure locale, mais pas le reste : la taille apparente d’un groupe, les distances entre groupes et la position globale sur la carte ne sont pas interprétables. Le résultat change aussi avec la graine et la perplexité. C’est un outil de visualisation, pas une méthode de clustering ni une étape de préparation pour un modèle.',
            'when_to_use' => [
                'Vous voulez voir si des données de grande dimension (images, mesures, plongements de mots) forment des groupes locaux.',
                'Vous voulez vérifier visuellement qu’une segmentation ou des classes connues se séparent.',
                'Vous avez quelques centaines à quelques dizaines de milliers d’individus.',
            ],
            'when_to_avoid' => [
                'Vous voulez mesurer des distances entre groupes ou leur taille : utilisez l’ACP ou le positionnement multidimensionnel (MDS).',
                'Vous devez projeter de nouveaux individus sur la carte : t-SNE n’a pas de transform ; utilisez UMAP ou l’ACP.',
                'Vous voulez des variables d’entrée pour un modèle : les axes t-SNE n’ont aucun sens stable.',
            ],
            'result_reading' => 'Pour chaque perplexité, le programme affiche la divergence KL finale et, en Python, la fidélité locale (trustworthiness, entre 0 et 1). La KL n’est comparable qu’à perplexité égale ; une fidélité au-dessus de 0,9 indique que les voisins de la carte sont bien de vrais voisins. Sur l’image, à faible perplexité (5) les espèces se fragmentent en petits amas ; à 30 ou 45, setosa forme un îlot nettement séparé et versicolor et virginica deux groupes voisins. Le piège est démontré ensuite : comparez les distances entre centres d’espèces dans l’espace d’origine et sur la carte. Les rapports entre ces distances ne sont généralement pas conservés, et la dispersion d’une espèce sur la carte ne reflète pas sa dispersion réelle (t-SNE a tendance à égaliser les densités). Si vous relancez avec une autre graine, la carte peut être tournée ou réarrangée : seule la structure de voisinage compte.',
            'report_sentence' => null,
            'common_errors' => [
                'Conclure qu’un groupe est « plus homogène » parce qu’il paraît plus compact sur la carte.',
                'Interpréter la distance entre deux îlots comme une mesure de ressemblance entre groupes.',
                'Montrer une seule carte avec une seule perplexité, sans vérifier la stabilité avec d’autres réglages et graines.',
                'Lancer un K-means sur les coordonnées t-SNE et présenter les groupes comme une segmentation.',
                'Oublier de standardiser les variables, ou d’ôter les doublons (Rtsne les refuse).',
            ],
            'program_part' => $partieNonSupervise,
            'visualization' => null,
            'taxonomies' => ['objectif-reduction-dimension', 'objectif-visualiser', 'domaine-analyse-multivariee', 'etape-explorer', 'outil-scikit-learn', 'outil-matplotlib', 'outil-rtsne'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'executed' => false,
                    'libraries' => ['matplotlib', 'numpy', 'pandas', 'scipy', 'scikit-learn'],
                    'target_versions' => ['Python 3.13', 'matplotlib 3.11', 'NumPy 2.4', 'pandas 3.0', 'SciPy 1.17', 'scikit-learn 1.9'],
                    'code' => <<<'PY'
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
import numpy as np
import pandas as pd
from scipy.spatial.distance import pdist
from sklearn.manifold import TSNE, trustworthiness
from sklearn.preprocessing import StandardScaler

iris = pd.read_csv("iris.csv")
X = StandardScaler().fit_transform(iris.drop(columns="espece"))
especes = iris["espece"].astype("category").cat.codes.to_numpy()  # 0, 1, 2.

fig, axes = plt.subplots(1, 3, figsize=(13, 4))
for ax, perplexite in zip(axes, [5, 30, 45]):
    tsne = TSNE(n_components=2, perplexity=perplexite, init="pca", learning_rate="auto", random_state=42)
    carte = tsne.fit_transform(X)
    fidelite = trustworthiness(X, carte, n_neighbors=10)  # 1 = voisinages parfaitement conservés.
    print(f"perplexité {perplexite} : KL = {tsne.kl_divergence_:.3f}, fidélité locale = {fidelite:.3f}")
    ax.scatter(carte[:, 0], carte[:, 1], c=especes, cmap="viridis", s=12)
    ax.set(title=f"perplexité = {perplexite}", xticks=[], yticks=[])
fig.suptitle("t-SNE de l'iris : la carte dépend de la perplexité")
plt.savefig("tsne-pieges-py.png", dpi=110, bbox_inches="tight")

# Piège : distances ENTRE groupes et taille des groupes sur la carte ne sont pas fiables.
centres_x = np.array([X[especes == c].mean(axis=0) for c in range(3)])
centres_c = np.array([carte[especes == c].mean(axis=0) for c in range(3)])
print("Distances entre espèces, espace d'origine :", pdist(centres_x).round(2))
print("Distances entre espèces, carte (perplexité 45) :", pdist(centres_c).round(2))
print("Dispersion de chaque espèce sur la carte :", [round(float(carte[especes == c].std()), 2) for c in range(3)])
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'matplotlib en mode Agg écrit l’image sans fenêtre. TSNE fait la projection ; trustworthiness mesure si les voisins sur la carte sont de vrais voisins ; pdist calcule des distances entre centres.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Préparer les données', 'explanation' => 'Les quatre mesures de l’iris sont standardisées. Les espèces sont converties en codes 0, 1, 2 pour colorier les points ; t-SNE ne les utilise pas.', 'line_start' => 10, 'line_end' => 12],
                        ['title' => 'Trois cartes, trois perplexités', 'explanation' => 'Pour chaque perplexité, TSNE calcule une carte 2D. init="pca" part de la projection ACP, ce qui stabilise la disposition globale ; learning_rate="auto" adapte le pas à la taille des données. kl_divergence_ est la valeur finale du critère minimisé.', 'line_start' => 14, 'line_end' => 19],
                        ['title' => 'Dessiner les cartes', 'explanation' => 'Chaque panneau montre une carte, sans graduations : les valeurs des axes t-SNE n’ont pas de sens. L’image est enregistrée en PNG.', 'line_start' => 20, 'line_end' => 23],
                        ['title' => 'Mettre le piège en évidence', 'explanation' => 'On calcule le centre de chaque espèce dans l’espace d’origine et sur la dernière carte (perplexité 45), puis les trois distances entre centres. Comparer les deux séries montre que les rapports de distance ne sont pas conservés. L’écart-type des coordonnées de chaque espèce montre que la taille apparente des groupes ne suit pas leur dispersion réelle.', 'line_start' => 25, 'line_end' => 30],
                    ],
                    'parameters' => [
                        ['name' => 'perplexity', 'role' => 'Taille effective du voisinage (environ le nombre de voisins pris en compte).', 'effect_if_increased' => 'La carte privilégie une structure plus large ; elle doit rester inférieure au nombre d’individus.', 'starting_value' => '30 (entre 5 et 50)'],
                        ['name' => 'init', 'role' => 'Position de départ des points : pca ou random.', 'effect_if_increased' => 'pca rend les cartes plus stables et conserve mieux la structure globale.', 'starting_value' => 'pca'],
                        ['name' => 'learning_rate', 'role' => 'Pas de l’optimisation.', 'effect_if_increased' => 'Trop grand, les points se dispersent en nuage ; trop petit, ils restent comprimés.', 'starting_value' => 'auto'],
                        ['name' => 'n_neighbors (trustworthiness)', 'role' => 'Nombre de voisins utilisés pour juger la fidélité locale.', 'effect_if_increased' => 'Juge une structure moins locale ; la fidélité tend à baisser.', 'starting_value' => '10'],
                        ['name' => 'random_state', 'role' => 'Fixe le hasard de l’optimisation.', 'effect_if_increased' => 'Une autre valeur donne une carte différente, souvent tournée ou réarrangée.', 'starting_value' => '42'],
                    ],
                ],
                [
                    'slug' => 'r-rtsne',
                    'language' => 'r',
                    'executed' => false,
                    'libraries' => ['Rtsne'],
                    'target_versions' => ['R 4.5', 'Rtsne 0.17'],
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(Rtsne))

iris_df <- read.csv("iris.csv")
garder <- !duplicated(iris_df[, 1:4])  # Rtsne refuse les lignes identiques.
X <- scale(iris_df[garder, 1:4])
espece <- factor(iris_df$espece[garder])

png("tsne-pieges-r.png", width = 1200, height = 420, res = 110)
par(mfrow = c(1, 3))
for (perplexite in c(5, 30, 45)) {
  set.seed(42)  # Même graine pour chaque carte : seule la perplexité change.
  res <- Rtsne(X, dims = 2, perplexity = perplexite, pca = FALSE, max_iter = 1000)
  cat("perplexité", perplexite, ": coût KL final =", round(tail(res$itercosts, 1), 3), "\n")
  plot(res$Y, col = c("#0891b2", "#047857", "#c2410c")[espece], pch = 19, cex = 0.6,
       main = paste("perplexité =", perplexite), xlab = "", ylab = "", axes = FALSE)
}
invisible(dev.off())

# Piège : distances ENTRE groupes et taille des groupes sur la carte ne sont pas fiables.
carte <- res$Y  # Dernière carte, perplexité 45.
centres_x <- apply(X, 2, function(v) tapply(v, espece, mean))
centres_c <- apply(carte, 2, function(v) tapply(v, espece, mean))
cat("Distances entre espèces, espace d'origine :\n")
print(round(dist(centres_x), 2))
cat("Distances entre espèces, carte t-SNE :\n")
print(round(dist(centres_c), 2))
print(round(tapply(carte[, 1], espece, sd), 2))  # Étalement horizontal de chaque espèce.
RCODE,
                    'explanations' => [
                        ['title' => 'Préparer les données', 'explanation' => 'Rtsne s’arrête avec une erreur si deux lignes sont identiques (l’iris en contient une paire) : on les retire avec duplicated. Les mesures sont standardisées ; les espèces servent seulement aux couleurs.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Ouvrir le fichier image', 'explanation' => 'png ouvre un fichier image et par(mfrow = c(1, 3)) le découpe en trois panneaux côte à côte.', 'line_start' => 8, 'line_end' => 9],
                        ['title' => 'Calculer trois cartes', 'explanation' => 'Pour chaque perplexité, on fixe la même graine puis Rtsne calcule la carte. pca = FALSE évite une ACP préalable inutile avec 4 variables. itercosts contient la divergence KL au fil des itérations : on affiche la dernière.', 'line_start' => 10, 'line_end' => 13],
                        ['title' => 'Dessiner et fermer', 'explanation' => 'Chaque carte est tracée sans axes, car leurs valeurs n’ont pas de sens. invisible(dev.off()) ferme le fichier sans afficher de message.', 'line_start' => 14, 'line_end' => 17],
                        ['title' => 'Mettre le piège en évidence', 'explanation' => 'tapply calcule le centre de chaque espèce, dans l’espace d’origine et sur la dernière carte. dist donne les distances entre centres : comparez les rapports. L’écart-type horizontal de chaque espèce montre que la taille apparente ne suit pas la dispersion réelle.', 'line_start' => 19, 'line_end' => 27],
                    ],
                    'parameters' => [
                        ['name' => 'perplexity', 'role' => 'Taille effective du voisinage.', 'effect_if_increased' => 'Structure plus large ; Rtsne exige 3 x perplexité < nombre de lignes - 1.', 'starting_value' => '30'],
                        ['name' => 'pca', 'role' => 'Réduit d’abord les données par ACP (50 axes par défaut).', 'effect_if_increased' => 'Utile avec des centaines de variables pour accélérer et débruiter.', 'starting_value' => 'FALSE avec peu de variables'],
                        ['name' => 'max_iter', 'role' => 'Nombre d’itérations de l’optimisation.', 'effect_if_increased' => 'Laisse converger la carte ; vérifiez que itercosts se stabilise.', 'starting_value' => '1000'],
                        ['name' => 'dims', 'role' => 'Dimension de la carte.', 'effect_if_increased' => '3 dimensions sont possibles, mais plus difficiles à lire.', 'starting_value' => '2'],
                    ],
                ],
            ],
        ],

        // 6. UMAP.
        [
            'slug' => 'umap',
            'title' => 'UMAP : réduction de dimension non linéaire',
            'level' => 'intermediaire',
            'summary' => 'Projeter des données de grande dimension en 2D ou en quelques dimensions avec UMAP, plus rapide que t-SNE et capable de placer de nouveaux individus.',
            'principle' => 'UMAP (Uniform Manifold Approximation and Projection) construit d’abord un graphe des plus proches voisins dans l’espace d’origine, où chaque lien reçoit un poids selon la proximité. Il cherche ensuite une représentation en faible dimension dont le graphe de voisinage ressemble le plus possible au premier. n_neighbors règle l’échelle observée : petit, UMAP se concentre sur la structure très locale ; grand, il préserve davantage l’organisation globale. min_dist règle l’espacement minimal des points sur la carte : petit, les groupes sont serrés ; grand, la carte est plus étalée. Par rapport à t-SNE, UMAP est plus rapide sur de gros volumes, conserve un peu mieux la structure globale et garde un modèle qui sait projeter de nouveaux points. Il partage cependant les mêmes limites : tailles et distances entre groupes restent à lire avec prudence.',
            'when_to_use' => [
                'Vous voulez visualiser des dizaines de milliers d’individus décrits par de nombreuses variables.',
                'Vous devez placer de nouveaux individus sur une carte déjà construite.',
                'Vous voulez réduire la dimension avant un clustering de densité (DBSCAN, HDBSCAN) ou un modèle.',
            ],
            'when_to_avoid' => [
                'Vous avez besoin d’axes interprétables (contribution des variables) : utilisez l’ACP.',
                'Vous voulez comparer des distances ou des tailles de groupes sur la carte.',
                'Vous avez peu d’individus (quelques dizaines) : le graphe de voisins est trop pauvre, l’ACP ou le MDS suffisent.',
            ],
            'result_reading' => 'L’image contient trois cartes des tumeurs colorées par diagnostic. Avec n_neighbors = 5, attendez-vous à de nombreux petits amas ; avec 15, à deux masses principales correspondant en grande partie aux tumeurs bénignes et malignes, avec une zone de contact ; avec 50 et min_dist = 0,5, à une carte plus continue et plus étalée. Si les couleurs sont complètement mélangées dans les trois cartes, vérifiez la standardisation. Ensuite, le programme affiche les dimensions de la carte d’apprentissage (455 lignes, 2 colonnes) et des nouveaux points projetés (114 lignes, 2 colonnes) : c’est la preuve que le modèle sait placer des individus qu’il n’a pas vus. En Python, l’exactitude d’une régression logistique sur 5 dimensions UMAP donne une idée de l’information conservée ; elle devrait être élevée, mais rarement meilleure qu’un modèle sur les 30 variables d’origine.',
            'report_sentence' => null,
            'common_errors' => [
                'Ajuster UMAP sur toutes les données, test compris, puis évaluer un modèle sur ces coordonnées : c’est une fuite de données.',
                'Interpréter la position absolue ou l’orientation de la carte, qui changent d’une graine à l’autre.',
                'Garder n_neighbors par défaut sans essayer d’autres valeurs, alors qu’il change fortement l’image.',
                'Oublier de standardiser des variables d’unités différentes.',
            ],
            'program_part' => $partieNonSupervise,
            'visualization' => null,
            'taxonomies' => ['objectif-reduction-dimension', 'objectif-visualiser', 'domaine-analyse-multivariee', 'etape-preparer', 'outil-umap', 'outil-scikit-learn'],
            'variants' => [
                [
                    'slug' => 'python-umap-learn',
                    'language' => 'python',
                    'executed' => false,
                    'libraries' => ['matplotlib', 'pandas', 'scikit-learn', 'umap-learn'],
                    'target_versions' => ['Python 3.12', 'matplotlib 3.9', 'pandas 2.2', 'scikit-learn 1.5', 'umap-learn 0.5.7'],
                    'code' => <<<'PY'
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
import pandas as pd
import umap
from sklearn.linear_model import LogisticRegression
from sklearn.model_selection import train_test_split
from sklearn.preprocessing import StandardScaler

cancer = pd.read_csv("cancer_sein.csv")
X = cancer.drop(columns="diagnostic")
y = (cancer["diagnostic"] == "maligne").astype(int)
X_app, X_nouv, y_app, y_nouv = train_test_split(X, y, test_size=0.2, stratify=y, random_state=42)
echelle = StandardScaler().fit(X_app)
Z_app, Z_nouv = echelle.transform(X_app), echelle.transform(X_nouv)

# Trois réglages : voisinage local (5), intermédiaire (15), large (50) avec points plus étalés.
fig, axes = plt.subplots(1, 3, figsize=(13, 4))
for ax, (voisins, dist_min) in zip(axes, [(5, 0.1), (15, 0.1), (50, 0.5)]):
    carte = umap.UMAP(n_neighbors=voisins, min_dist=dist_min, random_state=42).fit_transform(Z_app)
    ax.scatter(carte[:, 0], carte[:, 1], c=y_app, cmap="coolwarm", s=6)
    ax.set(title=f"n_neighbors={voisins}, min_dist={dist_min}", xticks=[], yticks=[])
fig.suptitle("UMAP des tumeurs (rouge : maligne) selon le réglage")
plt.savefig("umap-py.png", dpi=110, bbox_inches="tight")

# Contrairement à t-SNE, un modèle UMAP ajusté sait placer de nouveaux points.
reducteur = umap.UMAP(n_neighbors=15, min_dist=0.1, random_state=42).fit(Z_app)
print("Carte d'apprentissage :", reducteur.embedding_.shape)
print("Nouveaux points projetés :", reducteur.transform(Z_nouv).shape)

# UMAP comme étape de préparation : 5 dimensions puis une régression logistique.
reducteur5 = umap.UMAP(n_neighbors=15, n_components=5, random_state=42).fit(Z_app)
clf = LogisticRegression(max_iter=1000).fit(reducteur5.embedding_, y_app)
print("Exactitude sur les nouveaux points :", round(clf.score(reducteur5.transform(Z_nouv), y_nouv), 3))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'Le paquet s’installe sous le nom umap-learn mais s’importe sous le nom umap. Les autres imports servent à séparer les données, standardiser et tester un classifieur.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Séparer et standardiser', 'explanation' => 'On met 20 % des tumeurs de côté comme « nouveaux » individus. Le StandardScaler est ajusté sur la partie apprentissage seulement, puis appliqué aux deux parties.', 'line_start' => 10, 'line_end' => 15],
                        ['title' => 'Comparer trois réglages', 'explanation' => 'Pour chaque couple (n_neighbors, min_dist), fit_transform calcule une carte 2D des tumeurs d’apprentissage, coloriée par diagnostic. Fixer random_state rend la carte reproductible (et désactive le calcul parallèle, donc un peu plus lent).', 'line_start' => 17, 'line_end' => 24],
                        ['title' => 'Projeter de nouveaux points', 'explanation' => 'fit construit un modèle conservé en mémoire ; embedding_ contient la carte d’apprentissage et transform place les tumeurs mises de côté sans recalculer la carte.', 'line_start' => 26, 'line_end' => 29],
                        ['title' => 'UMAP avant un modèle', 'explanation' => 'Avec n_components=5, UMAP sert de réduction de dimension. La régression logistique est entraînée sur les 5 coordonnées d’apprentissage et évaluée sur les nouveaux points projetés : aucune information du test n’a servi à construire UMAP.', 'line_start' => 31, 'line_end' => 34],
                    ],
                    'parameters' => [
                        ['name' => 'n_neighbors', 'role' => 'Nombre de voisins du graphe : échelle de structure observée.', 'effect_if_increased' => 'Structure plus globale, petits amas fusionnés.', 'starting_value' => '15'],
                        ['name' => 'min_dist', 'role' => 'Espacement minimal des points sur la carte.', 'effect_if_increased' => 'Carte plus étalée, groupes moins serrés.', 'starting_value' => '0.1'],
                        ['name' => 'n_components', 'role' => 'Dimension de sortie.', 'effect_if_increased' => '2 pour voir, 5 à 20 pour préparer un clustering ou un modèle.', 'starting_value' => '2'],
                        ['name' => 'metric', 'role' => 'Distance utilisée pour les voisins (euclidienne par défaut, non modifiée ici).', 'effect_if_increased' => 'cosine convient aux textes ou plongements.', 'starting_value' => 'euclidean'],
                        ['name' => 'random_state', 'role' => 'Rend le résultat reproductible.', 'effect_if_increased' => 'Une autre valeur change l’orientation et la disposition de la carte.', 'starting_value' => '42'],
                    ],
                ],
                [
                    'slug' => 'r-uwot',
                    'language' => 'r',
                    'executed' => false,
                    'libraries' => ['uwot'],
                    'target_versions' => ['R 4.5', 'uwot 0.2'],
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(uwot))
set.seed(42)

cancer <- read.csv("cancer_sein.csv")
X <- as.matrix(cancer[, setdiff(names(cancer), "diagnostic")])
maligne <- cancer$diagnostic == "maligne"
nouv <- sample(nrow(X), 114)  # 20 % des tumeurs mises de côté.
X_app <- X[-nouv, ]
X_nouv <- X[nouv, ]

# Trois réglages : voisinage local (5), intermédiaire (15), large (50) avec points plus étalés.
png("umap-r.png", width = 1200, height = 420, res = 110)
par(mfrow = c(1, 3))
for (reglage in list(c(5, 0.1), c(15, 0.1), c(50, 0.5))) {
  carte <- umap(X_app, n_neighbors = reglage[1], min_dist = reglage[2], scale = "Z", seed = 42)
  plot(carte, col = ifelse(maligne[-nouv], "#be123c", "#0891b2"), pch = 19, cex = 0.5, axes = FALSE,
       xlab = "", ylab = "", main = sprintf("n_neighbors=%d, min_dist=%.1f", reglage[1], reglage[2]))
}
invisible(dev.off())

# Contrairement à t-SNE, un modèle UMAP conservé sait placer de nouveaux points.
modele <- umap(X_app, n_neighbors = 15, min_dist = 0.1, scale = "Z", seed = 42, ret_model = TRUE)
cat("Carte d'apprentissage :", dim(modele$embedding), "\n")
cat("Nouveaux points projetés :", dim(umap_transform(X_nouv, modele)), "\n")
RCODE,
                    'explanations' => [
                        ['title' => 'Charger et séparer', 'explanation' => 'uwot est l’implémentation R de UMAP. On garde les 30 mesures en matrice et on met 114 tumeurs (20 %) de côté pour tester la projection de nouveaux points.', 'line_start' => 1, 'line_end' => 9],
                        ['title' => 'Ouvrir l’image', 'explanation' => 'Un fichier PNG à trois panneaux côte à côte.', 'line_start' => 11, 'line_end' => 13],
                        ['title' => 'Comparer trois réglages', 'explanation' => 'Pour chaque couple (n_neighbors, min_dist), umap calcule une carte 2D. scale = "Z" standardise les colonnes à l’intérieur de la fonction ; seed rend le résultat reproductible. Les tumeurs malignes sont en rouge.', 'line_start' => 14, 'line_end' => 19],
                        ['title' => 'Garder le modèle et projeter', 'explanation' => 'ret_model = TRUE renvoie un modèle complet, dont embedding contient la carte. umap_transform place les nouvelles tumeurs en réutilisant la même standardisation et le même graphe.', 'line_start' => 21, 'line_end' => 24],
                    ],
                    'parameters' => [
                        ['name' => 'n_neighbors', 'role' => 'Nombre de voisins du graphe.', 'effect_if_increased' => 'Structure plus globale.', 'starting_value' => '15'],
                        ['name' => 'min_dist', 'role' => 'Espacement minimal des points sur la carte.', 'effect_if_increased' => 'Carte plus étalée.', 'starting_value' => '0.01 par défaut dans uwot, 0.1 ici'],
                        ['name' => 'scale', 'role' => 'Standardisation appliquée aux colonnes.', 'effect_if_increased' => 'Sans "Z", les variables de grande échelle dominent.', 'starting_value' => '"Z"'],
                        ['name' => 'ret_model', 'role' => 'Conserve le modèle pour umap_transform.', 'effect_if_increased' => 'Indispensable pour projeter de nouveaux points.', 'starting_value' => 'TRUE si besoin de projection'],
                        ['name' => 'seed', 'role' => 'Graine du générateur interne.', 'effect_if_increased' => 'Une autre graine change la disposition.', 'starting_value' => '42'],
                    ],
                ],
            ],
        ],

        // 7. Règles d’association.
        [
            'slug' => 'regles-association',
            'title' => 'Règles d’association : panier d’achat, Apriori, support, confiance et lift',
            'level' => 'debutant',
            'summary' => 'Trouver les produits souvent achetés ensemble et mesurer la force d’une règle « si pain, alors beurre » avec le support, la confiance et le lift.',
            'principle' => 'Une règle d’association s’écrit « si A, alors B », par exemple « si un panier contient du pain, il contient aussi du beurre ». Trois mesures la décrivent. Le support est la part des paniers qui contiennent A et B ensemble : il dit si la règle concerne beaucoup de clients. La confiance est la part des paniers contenant A qui contiennent aussi B : c’est la probabilité conditionnelle P(B sachant A). Le lift divise la confiance par le support de B seul : un lift de 1 signifie que A ne change rien à la probabilité d’acheter B, un lift de 2 qu’elle double. L’algorithme Apriori trouve efficacement les ensembles de produits fréquents en s’appuyant sur une propriété simple : si un ensemble est rare, tous les ensembles qui le contiennent le sont aussi, donc on ne les explore pas. Les règles sont ensuite construites à partir de ces ensembles fréquents et filtrées par confiance et lift.',
            'when_to_use' => [
                'Vous analysez des tickets de caisse, des paniers en ligne ou des listes d’articles consultés.',
                'Vous cherchez des idées de ventes croisées, de promotions ou de disposition en rayon.',
                'Vos données sont des listes d’éléments présents ou absents, sans quantité qui compte.',
            ],
            'when_to_avoid' => [
                'Vous voulez prouver un lien de cause à effet : une règle décrit une co-occurrence, pas une causalité.',
                'Vos produits sont très nombreux et tous rares : avec un support minimal bas, le nombre de règles explose.',
                'L’ordre des achats dans le temps compte : utilisez des méthodes de motifs séquentiels.',
            ],
            'result_reading' => 'Le programme affiche d’abord le support de chaque produit : comme les paniers sont simulés, chaque produit est présent dans environ 20 à 40 % des paniers, le beurre et le sucre un peu plus car ils sont ajoutés par les associations. Le tableau des règles est trié par lift décroissant. Vous devez retrouver en tête les associations introduites volontairement (pain et beurre, cafe et sucre, biere et chips, dans un sens ou dans l’autre), avec un lift nettement supérieur à 1 et une confiance de l’ordre de 0,5 ou plus. Une règle avec un lift proche de 1 n’apporte rien, même si sa confiance est élevée : elle reflète seulement la popularité du produit conclusion. En R, la ligne « règles redondantes » compte les règles qui n’apportent rien de plus qu’une règle plus simple ; s’il y en a beaucoup, filtrez-les.',
            'report_sentence' => 'La règle « pain implique beurre » concerne [support] % des paniers ; [confiance] % des paniers contenant du pain contiennent du beurre, soit [lift] fois plus que la fréquence du beurre dans l’ensemble des paniers.',
            'common_errors' => [
                'Classer les règles par confiance seule : un produit très populaire donne des confiances élevées sans lien réel (vérifiez le lift).',
                'Fixer un support minimal trop bas : des milliers de règles, souvent fondées sur quelques paniers.',
                'Lire « si A alors B » comme une causalité ou comme une règle symétrique (la confiance de B vers A est différente).',
                'Oublier que plusieurs règles testées produisent des associations fortes par hasard ; validez sur une autre période.',
            ],
            'program_part' => $partieNonSupervise,
            'visualization' => null,
            'taxonomies' => ['objectif-liaison', 'domaine-machine-learning', 'etape-explorer', 'outil-mlxtend', 'outil-arules'],
            'variants' => [
                [
                    'slug' => 'python-mlxtend',
                    'language' => 'python',
                    'executed' => false,
                    'libraries' => ['numpy', 'pandas', 'mlxtend'],
                    'target_versions' => ['Python 3.12', 'NumPy 2.1', 'pandas 2.2', 'mlxtend 0.23.4'],
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from mlxtend.frequent_patterns import apriori, association_rules
from mlxtend.preprocessing import TransactionEncoder

# 1 000 paniers simulés, avec quelques associations volontaires.
rng = np.random.default_rng(42)
produits = ["pain", "beurre", "lait", "cafe", "sucre", "biere", "chips", "couches"]
paniers = []
for _ in range(1000):
    panier = {str(p) for p in rng.choice(produits, size=rng.integers(1, 4), replace=False)}
    if "pain" in panier and rng.random() < 0.6:
        panier.add("beurre")
    if "cafe" in panier and rng.random() < 0.5:
        panier.add("sucre")
    if "biere" in panier and rng.random() < 0.5:
        panier.add("chips")
    paniers.append(sorted(panier))

# Tableau 0/1 : une ligne par panier, une colonne par produit.
encodeur = TransactionEncoder()
matrice = pd.DataFrame(encodeur.fit(paniers).transform(paniers), columns=encodeur.columns_)
print("Support de chaque produit :", matrice.mean().round(3).sort_values(ascending=False).to_dict())

frequents = apriori(matrice, min_support=0.03, use_colnames=True)
regles = association_rules(frequents, num_itemsets=len(matrice), metric="lift", min_threshold=1.2)
regles = regles[regles["confidence"] >= 0.3].sort_values("lift", ascending=False)
regles["si"] = regles["antecedents"].apply(lambda s: ", ".join(sorted(s)))
regles["alors"] = regles["consequents"].apply(lambda s: ", ".join(sorted(s)))
print(regles[["si", "alors", "support", "confidence", "lift"]].head(10).round(3).to_string(index=False))
PY,
                    'explanations' => [
                        ['title' => 'Importer mlxtend', 'explanation' => 'mlxtend (pip install mlxtend) fournit TransactionEncoder pour coder les paniers, apriori pour les ensembles fréquents et association_rules pour les règles.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Simuler des paniers', 'explanation' => 'Chaque panier reçoit 1 à 3 produits au hasard. On ajoute ensuite des associations connues : le beurre avec le pain (60 % des cas), le sucre avec le café, les chips avec la bière. Ces associations doivent ressortir dans les règles.', 'line_start' => 6, 'line_end' => 18],
                        ['title' => 'Coder les paniers en 0/1', 'explanation' => 'TransactionEncoder transforme la liste de paniers en tableau booléen : une ligne par panier, une colonne par produit. La moyenne d’une colonne est le support du produit.', 'line_start' => 20, 'line_end' => 23],
                        ['title' => 'Trouver les ensembles fréquents', 'explanation' => 'apriori garde les ensembles de produits présents dans au moins 3 % des paniers. use_colnames=True affiche les noms de produits plutôt que des numéros de colonnes.', 'line_start' => 25, 'line_end' => 25],
                        ['title' => 'Construire et filtrer les règles', 'explanation' => 'association_rules crée toutes les règles possibles à partir des ensembles fréquents et garde celles dont le lift dépasse 1,2. num_itemsets (le nombre de paniers) est demandé par les versions récentes de mlxtend. On garde ensuite une confiance d’au moins 0,3, on trie par lift et on écrit les ensembles en texte lisible.', 'line_start' => 26, 'line_end' => 30],
                    ],
                    'parameters' => [
                        ['name' => 'min_support', 'role' => 'Part minimale de paniers contenant l’ensemble.', 'effect_if_increased' => 'Moins d’ensembles et de règles, mais plus solides.', 'starting_value' => '0.01 à 0.05 selon le volume'],
                        ['name' => 'metric / min_threshold', 'role' => 'Mesure et seuil utilisés pour garder les règles.', 'effect_if_increased' => 'Un seuil de lift plus haut ne garde que les associations fortes.', 'starting_value' => 'lift > 1.2'],
                        ['name' => 'confidence (filtre)', 'role' => 'Probabilité minimale de B sachant A.', 'effect_if_increased' => 'Règles plus fiables, moins nombreuses.', 'starting_value' => '0.3 à 0.5'],
                        ['name' => 'use_colnames', 'role' => 'Affiche les noms de produits dans les ensembles.', 'effect_if_increased' => 'Sans lui, les ensembles contiennent des numéros de colonnes.', 'starting_value' => 'True'],
                    ],
                ],
                [
                    'slug' => 'r-arules',
                    'language' => 'r',
                    'executed' => false,
                    'libraries' => ['arules'],
                    'target_versions' => ['R 4.5', 'arules 1.7'],
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(arules))
set.seed(42)

# 1 000 paniers simulés, avec quelques associations volontaires.
produits <- c("pain", "beurre", "lait", "cafe", "sucre", "biere", "chips", "couches")
paniers <- lapply(1:1000, function(i) {
  panier <- sample(produits, sample(1:3, 1))
  if ("pain" %in% panier && runif(1) < 0.6) panier <- c(panier, "beurre")
  if ("cafe" %in% panier && runif(1) < 0.5) panier <- c(panier, "sucre")
  if ("biere" %in% panier && runif(1) < 0.5) panier <- c(panier, "chips")
  unique(panier)
})
trans <- as(paniers, "transactions")
print(round(sort(itemFrequency(trans), decreasing = TRUE), 3))

regles <- apriori(trans, parameter = list(supp = 0.03, conf = 0.3, minlen = 2),
                  control = list(verbose = FALSE))
regles <- subset(regles, lift > 1.2)
inspect(head(sort(regles, by = "lift"), 10))
cat("Règles redondantes :", sum(is.redundant(regles)), "\n")
RCODE,
                    'explanations' => [
                        ['title' => 'Charger arules', 'explanation' => 'arules est le package de référence en R pour les règles d’association ; il travaille sur un objet de classe transactions.', 'line_start' => 1, 'line_end' => 2],
                        ['title' => 'Simuler des paniers', 'explanation' => 'Chaque panier tire 1 à 3 produits, puis reçoit les associations volontaires (beurre avec pain, sucre avec café, chips avec bière). unique évite un produit en double dans un panier.', 'line_start' => 4, 'line_end' => 12],
                        ['title' => 'Créer les transactions', 'explanation' => 'as(…, "transactions") convertit la liste en matrice creuse paniers x produits. itemFrequency donne le support de chaque produit.', 'line_start' => 13, 'line_end' => 14],
                        ['title' => 'Lancer Apriori', 'explanation' => 'apriori cherche les règles de support au moins 3 % et de confiance au moins 30 %, avec au moins deux produits (minlen = 2, pour éviter les règles sans antécédent). verbose = FALSE coupe le journal de calcul.', 'line_start' => 16, 'line_end' => 17],
                        ['title' => 'Filtrer et lire', 'explanation' => 'subset garde les règles de lift supérieur à 1,2 ; sort et inspect affichent les 10 plus fortes avec lhs (si), rhs (alors), support, confidence, coverage, lift et count. is.redundant repère les règles qu’une règle plus simple explique déjà.', 'line_start' => 18, 'line_end' => 20],
                    ],
                    'parameters' => [
                        ['name' => 'supp', 'role' => 'Support minimal des règles.', 'effect_if_increased' => 'Moins de règles, plus solides.', 'starting_value' => '0.01 à 0.05'],
                        ['name' => 'conf', 'role' => 'Confiance minimale.', 'effect_if_increased' => 'Règles plus fiables, moins nombreuses.', 'starting_value' => '0.3 à 0.5'],
                        ['name' => 'minlen', 'role' => 'Nombre minimal de produits dans la règle (antécédent + conclusion).', 'effect_if_increased' => 'À 3, on ne garde que des règles à deux antécédents ou plus.', 'starting_value' => '2'],
                        ['name' => 'lift (subset)', 'role' => 'Seuil de lift pour garder une règle.', 'effect_if_increased' => 'Seules les associations les plus marquées restent.', 'starting_value' => '1.2'],
                    ],
                ],
            ],
        ],

        // 8. SHAP.
        [
            'slug' => 'shap-valeurs',
            'title' => 'SHAP : expliquer une prédiction et le modèle global',
            'level' => 'avance',
            'summary' => 'Décomposer chaque prédiction d’un modèle en contributions des variables (valeurs de Shapley), puis agréger ces contributions pour comprendre le modèle entier.',
            'principle' => 'Les valeurs SHAP (SHapley Additive exPlanations) viennent de la théorie des jeux : on cherche la part de chaque « joueur » (chaque variable) dans le « gain » (l’écart entre la prédiction pour un individu et la prédiction moyenne). La contribution d’une variable est la moyenne de son apport marginal sur tous les ordres possibles d’ajout des variables. La propriété clé est l’additivité : valeur de base (prédiction moyenne) + somme des valeurs SHAP = prédiction de l’individu. On lit donc pour un logement : « le revenu médian élevé ajoute 0,8 au prix prédit, la latitude en retire 0,3 ». Pour les modèles à arbres (forêts, boosting), l’algorithme TreeSHAP calcule ces valeurs exactement et rapidement. En agrégeant les valeurs absolues sur beaucoup d’individus, on obtient une importance globale, et le graphique en essaim (beeswarm) montre en plus le sens de l’effet selon la valeur de la variable.',
            'when_to_use' => [
                'Vous devez justifier une prédiction individuelle (refus de crédit, alerte de fraude, estimation de prix).',
                'Vous voulez une importance des variables qui indique aussi le sens de l’effet.',
                'Vous utilisez un modèle à arbres (forêt, XGBoost, LightGBM) pour lequel TreeSHAP est exact et rapide.',
            ],
            'when_to_avoid' => [
                'Vous voulez une conclusion causale (« augmenter le revenu ferait monter le prix ») : SHAP explique le modèle, pas le monde.',
                'Vos variables sont très corrélées : le crédit se répartit de façon arbitraire entre elles ; regroupez-les ou interprétez-les ensemble.',
                'Le modèle n’est ni à arbres ni linéaire et les données sont volumineuses : KernelSHAP devient très lent.',
            ],
            'result_reading' => 'La première partie concerne un seul logement. La valeur de base est la prédiction moyenne du modèle, autour de 2 (centaines de milliers de dollars) sur ce jeu. Les contributions sont triées par valeur absolue : attendez-vous à voir revenu_median, latitude, longitude et occupants_moyens en tête. Une valeur positive pousse la prédiction vers le haut, une négative vers le bas. Vérification indispensable : « base + contributions » doit être égal, à l’arrondi près, à la prédiction du modèle. Si ce n’est pas le cas, l’explicateur ne correspond pas au modèle. La seconde partie donne l’importance globale (moyenne des valeurs absolues) : revenu_median devrait dominer. Sur le graphique en essaim, chaque point est un logement, la couleur indique la valeur de la variable (rouge élevé, bleu faible) et la position horizontale l’effet : pour revenu_median, les points rouges doivent être à droite.',
            'report_sentence' => 'D’après les valeurs SHAP calculées sur 500 logements de test, le revenu médian du quartier est la variable la plus influente (contribution absolue moyenne de [valeur]) ; un revenu élevé augmente systématiquement la valeur prédite.',
            'common_errors' => [
                'Lire une valeur SHAP comme un effet causal ou comme le coefficient d’une régression.',
                'Calculer SHAP sur les données d’entraînement seules et en tirer des conclusions sur des données nouvelles.',
                'Oublier que, pour un classifieur, les valeurs SHAP sont souvent en log-odds et non en probabilité.',
                'Comparer des importances SHAP entre deux modèles différents comme si elles étaient sur la même échelle.',
            ],
            'program_part' => $partieEvaluation,
            'visualization' => 'feature-importance',
            'taxonomies' => ['domaine-evaluation', 'domaine-machine-learning', 'etape-interpreter', 'outil-shap', 'outil-scikit-learn', 'outil-xgboost'],
            'variants' => [
                [
                    'slug' => 'python-shap',
                    'language' => 'python',
                    'executed' => false,
                    'libraries' => ['matplotlib', 'numpy', 'pandas', 'scikit-learn', 'shap'],
                    'target_versions' => ['Python 3.12', 'matplotlib 3.9', 'NumPy 2.1', 'pandas 2.2', 'scikit-learn 1.5', 'shap 0.46'],
                    'code' => <<<'PY'
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
import numpy as np
import pandas as pd
import shap
from sklearn.ensemble import RandomForestRegressor
from sklearn.model_selection import train_test_split

logements = pd.read_csv("logements_californie.csv")
X = logements.drop(columns="valeur_mediane")
y = logements["valeur_mediane"]
X_app, X_test, y_app, y_test = train_test_split(X, y, test_size=0.2, random_state=42)
modele = RandomForestRegressor(n_estimators=100, min_samples_leaf=10, n_jobs=-1, random_state=42)
modele.fit(X_app, y_app)

explicateur = shap.TreeExplainer(modele)
echantillon = X_test.sample(500, random_state=42)  # SHAP est coûteux : 500 logements suffisent.
valeurs = explicateur(echantillon)  # Objet Explanation : une valeur par logement et par variable.

# 1) Expliquer UNE prédiction : valeur de base + somme des contributions = prédiction.
base = float(valeurs.base_values[0])
contributions = pd.Series(valeurs.values[0], index=X.columns)
print("Valeur de base (prédiction moyenne) :", round(base, 3))
print(contributions.sort_values(key=np.abs, ascending=False).round(3))
print("Base + contributions :", round(base + contributions.sum(), 3))
print("Prédiction de la forêt :", round(modele.predict(echantillon.iloc[[0]])[0], 3))

# 2) Vue globale : moyenne des |SHAP| et graphique en essaim (beeswarm).
importance = pd.Series(np.abs(valeurs.values).mean(axis=0), index=X.columns)
print(importance.sort_values(ascending=False).round(3))
shap.plots.beeswarm(valeurs, show=False)
plt.savefig("shap-valeurs-py.png", dpi=110, bbox_inches="tight")
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'shap (pip install shap) calcule les valeurs de Shapley et trace les graphiques ; matplotlib en mode Agg écrit l’image dans un fichier.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Entraîner le modèle à expliquer', 'explanation' => 'Une forêt aléatoire prédit la valeur médiane des logements à partir des 8 autres colonnes. min_samples_leaf=10 limite la profondeur des arbres, ce qui accélère aussi le calcul SHAP.', 'line_start' => 10, 'line_end' => 15],
                        ['title' => 'Calculer les valeurs SHAP', 'explanation' => 'TreeExplainer utilise l’algorithme exact pour les arbres. On l’applique à 500 logements de test tirés au hasard. L’objet renvoyé contient values (500 x 8 contributions), base_values (prédiction moyenne) et data (valeurs des variables).', 'line_start' => 17, 'line_end' => 19],
                        ['title' => 'Expliquer un logement', 'explanation' => 'Pour le premier logement de l’échantillon, on affiche la valeur de base puis les 8 contributions triées par valeur absolue. On vérifie l’additivité : base + somme des contributions doit retrouver la prédiction de la forêt.', 'line_start' => 21, 'line_end' => 27],
                        ['title' => 'Vue globale', 'explanation' => 'La moyenne des valeurs absolues par colonne donne l’importance globale de chaque variable. shap.plots.beeswarm montre tous les logements : un point par logement et par variable, coloré par la valeur de la variable. show=False permet d’enregistrer la figure au lieu de l’afficher.', 'line_start' => 29, 'line_end' => 33],
                    ],
                    'parameters' => [
                        ['name' => 'taille de l’échantillon', 'role' => 'Nombre de logements expliqués.', 'effect_if_increased' => 'Vue globale plus fiable, calcul plus long.', 'starting_value' => '500 à 2 000'],
                        ['name' => 'min_samples_leaf', 'role' => 'Taille minimale des feuilles de la forêt.', 'effect_if_increased' => 'Arbres plus courts : modèle plus lisse et SHAP plus rapide.', 'starting_value' => '10'],
                        ['name' => 'n_estimators', 'role' => 'Nombre d’arbres.', 'effect_if_increased' => 'Prédictions plus stables, SHAP proportionnellement plus long.', 'starting_value' => '100'],
                        ['name' => 'show=False', 'role' => 'Empêche shap d’afficher la figure à l’écran.', 'effect_if_increased' => 'Nécessaire pour la sauvegarder avec plt.savefig.', 'starting_value' => 'False'],
                    ],
                ],
                [
                    'slug' => 'r-shapviz',
                    'language' => 'r',
                    'executed' => false,
                    'libraries' => ['xgboost', 'shapviz', 'ggplot2'],
                    'target_versions' => ['R 4.5', 'xgboost 3.2', 'shapviz 0.10', 'ggplot2 4.0'],
                    'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(xgboost)
  library(shapviz)
  library(ggplot2)
})
set.seed(42)

logements <- read.csv("logements_californie.csv")
X <- as.matrix(logements[, setdiff(names(logements), "valeur_mediane")])
y <- logements$valeur_mediane
app <- sample(nrow(X), round(0.8 * nrow(X)))
dapp <- xgb.DMatrix(X[app, ], label = y[app])
modele <- xgb.train(params = list(objective = "reg:squarederror", max_depth = 6, eta = 0.1),
                    data = dapp, nrounds = 300)

X_test <- X[-app, ]
echantillon <- X_test[sample(nrow(X_test), 500), ]  # SHAP est coûteux : 500 logements suffisent.
sv <- shapviz(modele, X_pred = echantillon)  # Valeurs SHAP exactes (TreeSHAP intégré à xgboost).

# 1) Expliquer UNE prédiction : valeur de base + somme des contributions = prédiction.
base <- get_baseline(sv)
contributions <- get_shap_values(sv)[1, ]
cat("Valeur de base :", round(base, 3), "\n")
print(round(contributions[order(-abs(contributions))], 3))
cat("Base + contributions :", round(base + sum(contributions), 3), "\n")
cat("Prédiction du modèle :", round(predict(modele, echantillon[1, , drop = FALSE]), 3), "\n")

# 2) Vue globale : moyenne des |SHAP| et graphique en essaim.
print(round(sort(colMeans(abs(get_shap_values(sv))), decreasing = TRUE), 3))
graphique <- sv_importance(sv, kind = "beeswarm")
ggsave("shap-valeurs-r.png", graphique, width = 7, height = 4.5, dpi = 110)
RCODE,
                    'explanations' => [
                        ['title' => 'Charger les packages', 'explanation' => 'xgboost entraîne le modèle et sait calculer lui-même les valeurs SHAP de ses arbres. shapviz les récupère et les met en forme ; ggplot2 sert à enregistrer le graphique.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Entraîner un boosting', 'explanation' => 'On sépare 80 % des logements pour l’apprentissage, puis xgb.train ajuste 300 arbres de profondeur 6 avec un taux d’apprentissage de 0,1. xgboost travaille sur une matrice numérique (xgb.DMatrix).', 'line_start' => 8, 'line_end' => 14],
                        ['title' => 'Calculer les valeurs SHAP', 'explanation' => 'On tire 500 logements de test. shapviz appelle la prédiction de contributions de xgboost (TreeSHAP exact) et range valeurs SHAP, valeur de base et données dans un même objet.', 'line_start' => 16, 'line_end' => 18],
                        ['title' => 'Expliquer un logement', 'explanation' => 'get_baseline donne la prédiction moyenne, get_shap_values la matrice des contributions. On trie celles du premier logement par valeur absolue, puis on vérifie que base + somme retrouve la prédiction du modèle.', 'line_start' => 20, 'line_end' => 26],
                        ['title' => 'Vue globale', 'explanation' => 'colMeans(abs(…)) donne l’importance globale. sv_importance avec kind = "beeswarm" trace le graphique en essaim (un objet ggplot), enregistré avec ggsave. sv_waterfall(sv, row_id = 1) tracerait la décomposition du premier logement.', 'line_start' => 28, 'line_end' => 31],
                    ],
                    'parameters' => [
                        ['name' => 'max_depth', 'role' => 'Profondeur maximale des arbres du boosting.', 'effect_if_increased' => 'Interactions plus complexes, risque de surapprentissage.', 'starting_value' => '6'],
                        ['name' => 'eta', 'role' => 'Taux d’apprentissage du boosting.', 'effect_if_increased' => 'Apprentissage plus rapide mais moins fin ; à compenser par moins d’arbres.', 'starting_value' => '0.1'],
                        ['name' => 'nrounds', 'role' => 'Nombre d’arbres.', 'effect_if_increased' => 'Meilleur ajustement jusqu’au surapprentissage.', 'starting_value' => '300'],
                        ['name' => 'kind', 'role' => 'Type de graphique d’importance : bar ou beeswarm.', 'effect_if_increased' => 'beeswarm montre aussi le sens de l’effet.', 'starting_value' => 'beeswarm'],
                    ],
                ],
            ],
        ],

        // 9. LIME, PDP et ICE.
        [
            'slug' => 'lime-dependance-partielle',
            'title' => 'LIME et dépendance partielle (PDP, ICE)',
            'level' => 'avance',
            'summary' => 'Expliquer une prédiction par un modèle simple ajusté localement (LIME) et montrer comment la prédiction varie avec une variable (PDP pour la moyenne, ICE pour chaque individu).',
            'principle' => 'LIME (Local Interpretable Model-agnostic Explanations) explique une prédiction en regardant le modèle autour d’un seul individu. Il fabrique des milliers d’individus voisins en perturbant ses valeurs, demande au modèle leurs prédictions, puis ajuste sur ces voisins un modèle linéaire simple, pondéré par la proximité. Les coefficients de ce modèle local disent quelles variables poussent la prédiction vers le haut ou le bas, ici et seulement ici. La dépendance partielle (PDP, Partial Dependence Plot) répond à une autre question : en moyenne, comment la prédiction change-t-elle quand une variable varie, les autres restant telles qu’elles sont dans les données ? On fixe la variable à une valeur pour tous les individus, on moyenne les prédictions, et on recommence pour une grille de valeurs. Les courbes ICE (Individual Conditional Expectation) tracent la même chose individu par individu : si elles ne sont pas parallèles, l’effet de la variable dépend des autres variables (interaction), ce que la moyenne PDP masque.',
            'when_to_use' => [
                'Vous devez donner une explication locale d’une prédiction quel que soit le type de modèle (réseau, boosting, SVM).',
                'Vous voulez montrer la forme de l’effet d’une variable (croissant, en seuil, en U) sur la prédiction.',
                'Vous soupçonnez des interactions et voulez les voir avec les courbes ICE.',
            ],
            'when_to_avoid' => [
                'Vous avez besoin d’explications stables et reproductibles au chiffre près : LIME varie avec le tirage des voisins.',
                'La variable étudiée par PDP est fortement corrélée à d’autres : le PDP fabrique des combinaisons irréalistes ; préférez les graphiques ALE.',
                'Vous voulez une décomposition additive exacte de la prédiction : utilisez SHAP.',
            ],
            'result_reading' => 'Le programme affiche d’abord la probabilité de malignité prédite par la forêt pour la tumeur choisie. Viennent ensuite les 5 règles de LIME, par exemple « worst_radius > 18,8 » avec un poids positif : un poids positif pousse vers « maligne », un négatif vers « bénigne ». Les variables attendues en tête sont celles liées à la taille et à la concavité (worst_radius, worst_area, worst_concave_points). Le R² du modèle local indique s’il imite bien la forêt autour de ce point : en dessous de 0,5, l’explication est peu fiable. En R, iml affiche les coefficients locaux et leur effet. Sur le graphique PDP et ICE, la courbe épaisse (moyenne) doit monter avec worst_radius : au-delà d’un certain rayon, la probabilité de malignité augmente nettement. Les courbes fines (une par tumeur) qui ont des formes différentes signalent des interactions. Si le PDP est plat alors que la variable est réputée importante, vérifiez la corrélation avec d’autres variables de taille.',
            'report_sentence' => null,
            'common_errors' => [
                'Présenter une explication LIME comme une vérité sur le modèle global : elle ne vaut qu’autour de l’individu expliqué.',
                'Relancer LIME une seule fois : avec un autre tirage, les poids et parfois les variables changent ; augmentez num_samples.',
                'Lire un PDP comme un effet causal ou ignorer qu’il fabrique des combinaisons de variables qui n’existent pas.',
                'Ne regarder que la courbe moyenne et rater les interactions visibles sur les courbes ICE.',
            ],
            'program_part' => $partieEvaluation,
            'visualization' => null,
            'taxonomies' => ['domaine-evaluation', 'objectif-classification', 'etape-interpreter', 'outil-lime', 'outil-scikit-learn', 'outil-iml', 'outil-randomforest'],
            'variants' => [
                [
                    'slug' => 'python-lime-scikit-learn',
                    'language' => 'python',
                    'executed' => false,
                    'libraries' => ['matplotlib', 'pandas', 'scikit-learn', 'lime'],
                    'target_versions' => ['Python 3.12', 'matplotlib 3.9', 'pandas 2.2', 'scikit-learn 1.5', 'lime 0.2.0.1'],
                    'code' => <<<'PY'
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
import pandas as pd
from lime.lime_tabular import LimeTabularExplainer
from sklearn.ensemble import RandomForestClassifier
from sklearn.inspection import PartialDependenceDisplay
from sklearn.model_selection import train_test_split

cancer = pd.read_csv("cancer_sein.csv")
X = cancer.drop(columns="diagnostic")
y = (cancer["diagnostic"] == "maligne").astype(int)
X_app, X_test, y_app, y_test = train_test_split(X, y, test_size=0.25, stratify=y, random_state=42)
modele = RandomForestClassifier(n_estimators=300, random_state=42).fit(X_app, y_app)

def predire(tableau):  # LIME envoie des tableaux NumPy : on remet les noms de colonnes.
    return modele.predict_proba(pd.DataFrame(tableau, columns=X.columns))

# LIME : un modèle linéaire simple, ajusté autour d'UNE tumeur, imite la forêt localement.
explicateur = LimeTabularExplainer(X_app.to_numpy(), feature_names=list(X.columns),
                                   class_names=["benigne", "maligne"], mode="classification",
                                   discretize_continuous=True, random_state=42)
tumeur = X_test.iloc[0].to_numpy()
explication = explicateur.explain_instance(tumeur, predire, num_features=5, num_samples=5000)
print("Probabilité de malignité prédite par la forêt :", round(predire(tumeur[None, :])[0, 1], 3))
for regle, poids in explication.as_list():
    print(f"{regle:<45} {poids:+.3f}")
print("R² du modèle local :", round(explication.score, 3))

# PDP (courbe moyenne) et ICE (une courbe fine par tumeur) pour deux variables.
fig, axes = plt.subplots(1, 2, figsize=(11, 4))
PartialDependenceDisplay.from_estimator(modele, X_test, features=["worst_radius", "worst_concave_points"],
                                        kind="both", subsample=50, random_state=42, ax=axes)
fig.suptitle("Effet moyen (PDP) et effets individuels (ICE) sur la probabilité de malignité")
plt.savefig("lime-dependance-partielle-py.png", dpi=110, bbox_inches="tight")
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'LimeTabularExplainer vient du paquet lime (pip install lime) ; PartialDependenceDisplay est intégré à scikit-learn.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Entraîner le modèle à expliquer', 'explanation' => 'Une forêt de 300 arbres prédit si une tumeur est maligne à partir des 30 mesures ; un quart des tumeurs est gardé pour le test.', 'line_start' => 10, 'line_end' => 14],
                        ['title' => 'Adapter la fonction de prédiction', 'explanation' => 'LIME appelle la fonction de prédiction avec des tableaux NumPy. Comme la forêt a été entraînée sur un DataFrame, predire remet les noms de colonnes pour éviter un avertissement et garantir le bon ordre.', 'line_start' => 16, 'line_end' => 17],
                        ['title' => 'Créer l’explicateur LIME', 'explanation' => 'L’explicateur apprend la distribution des variables sur les données d’apprentissage, pour générer des voisins réalistes. discretize_continuous=True découpe les variables en quartiles : les explications prennent la forme de règles lisibles comme « worst_radius > 18,8 ».', 'line_start' => 19, 'line_end' => 22],
                        ['title' => 'Expliquer une tumeur', 'explanation' => 'explain_instance génère 5 000 voisins de la première tumeur de test, les fait prédire par la forêt et ajuste un modèle linéaire pondéré. as_list donne les 5 règles les plus influentes et leur poids pour la classe maligne ; score est le R² de ce modèle local.', 'line_start' => 23, 'line_end' => 28],
                        ['title' => 'Tracer PDP et ICE', 'explanation' => 'from_estimator calcule la dépendance partielle de la probabilité de malignité pour deux variables. kind="both" superpose la courbe moyenne (PDP) et 50 courbes individuelles (ICE) tirées au hasard.', 'line_start' => 30, 'line_end' => 35],
                    ],
                    'parameters' => [
                        ['name' => 'num_features', 'role' => 'Nombre de variables gardées dans l’explication locale.', 'effect_if_increased' => 'Explication plus complète mais moins lisible.', 'starting_value' => '5'],
                        ['name' => 'num_samples', 'role' => 'Nombre de voisins générés autour de l’individu.', 'effect_if_increased' => 'Explication plus stable, calcul plus long.', 'starting_value' => '5000'],
                        ['name' => 'discretize_continuous', 'role' => 'Découpe les variables numériques en intervalles.', 'effect_if_increased' => 'Avec False, les poids portent sur les valeurs standardisées, moins lisibles.', 'starting_value' => 'True'],
                        ['name' => 'kind', 'role' => 'average (PDP), individual (ICE) ou both.', 'effect_if_increased' => 'both montre à la fois la moyenne et la diversité des effets.', 'starting_value' => 'both'],
                        ['name' => 'subsample', 'role' => 'Nombre de courbes ICE tracées.', 'effect_if_increased' => 'Plus de courbes, graphique plus chargé.', 'starting_value' => '50'],
                    ],
                ],
                [
                    'slug' => 'r-iml',
                    'language' => 'r',
                    'executed' => false,
                    'libraries' => ['randomForest', 'iml', 'ggplot2'],
                    'target_versions' => ['R 4.5', 'randomForest 4.7', 'iml 0.11', 'ggplot2 4.0'],
                    'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(randomForest)
  library(iml)
  library(ggplot2)
})
set.seed(42)

cancer <- read.csv("cancer_sein.csv", stringsAsFactors = TRUE)
app <- sample(nrow(cancer), round(0.75 * nrow(cancer)))
modele <- randomForest(diagnostic ~ ., data = cancer[app, ], ntree = 300)
X_test <- cancer[-app, setdiff(names(cancer), "diagnostic")]

# Enveloppe commune à toutes les méthodes iml : probabilité de la classe "maligne".
predicteur <- Predictor$new(modele, data = X_test, type = "prob", class = "maligne")

# Explication locale façon LIME : régression pondérée autour d'une tumeur (glmnet et gower requis).
explication_locale <- LocalModel$new(predicteur, x.interest = X_test[1, ], k = 5)
cat("Probabilité de malignité prédite :", round(predicteur$predict(X_test[1, ])[[1]], 3), "\n")
print(explication_locale$results[, c("feature.value", "effect")])

# PDP (moyenne) et ICE (une courbe par tumeur) pour une variable.
effet <- FeatureEffect$new(predicteur, feature = "worst_radius", method = "pdp+ice")
pdp <- effet$results[effet$results$.type == "pdp", ]
print(round(pdp[round(seq(1, nrow(pdp), length.out = 5)), c("worst_radius", ".value")], 3))
graphique <- plot(effet) + ggtitle("Effet de worst_radius : moyenne (PDP) et tumeurs (ICE)")
ggsave("lime-dependance-partielle-r.png", graphique, width = 7, height = 4.5, dpi = 110)
RCODE,
                    'explanations' => [
                        ['title' => 'Charger les packages', 'explanation' => 'randomForest entraîne le modèle ; iml fournit, avec une même interface, des explications locales (LocalModel, dans l’esprit de LIME), la dépendance partielle et les courbes ICE (FeatureEffect). LocalModel a besoin des packages glmnet et gower installés.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Entraîner la forêt', 'explanation' => 'Le diagnostic est lu comme facteur ; la forêt est entraînée sur 75 % des tumeurs. X_test contient les mesures des tumeurs restantes, sans la colonne à prédire.', 'line_start' => 8, 'line_end' => 11],
                        ['title' => 'Envelopper le modèle', 'explanation' => 'Predictor$new réunit modèle, données et type de prédiction. type = "prob" et class = "maligne" font que toutes les explications porteront sur la probabilité de malignité.', 'line_start' => 13, 'line_end' => 14],
                        ['title' => 'Explication locale', 'explanation' => 'LocalModel ajuste une régression pondérée par la proximité autour de la première tumeur de test, en gardant k = 5 variables. results donne la valeur de chaque variable pour cette tumeur et son effet (coefficient x valeur).', 'line_start' => 16, 'line_end' => 19],
                        ['title' => 'PDP et ICE', 'explanation' => 'FeatureEffect avec method = "pdp+ice" calcule la courbe moyenne et une courbe par tumeur pour worst_radius. On affiche 5 points de la courbe moyenne, puis plot renvoie un graphique ggplot enregistré avec ggsave.', 'line_start' => 21, 'line_end' => 26],
                    ],
                    'parameters' => [
                        ['name' => 'k (LocalModel)', 'role' => 'Nombre de variables gardées dans le modèle local.', 'effect_if_increased' => 'Explication plus complète, moins lisible.', 'starting_value' => '5'],
                        ['name' => 'class', 'role' => 'Classe dont on explique la probabilité.', 'effect_if_increased' => 'Avec "benigne", tous les effets changent de signe.', 'starting_value' => '"maligne"'],
                        ['name' => 'method', 'role' => 'pdp, ice, pdp+ice ou ale.', 'effect_if_increased' => 'ale est préférable si la variable est très corrélée à d’autres.', 'starting_value' => 'pdp+ice'],
                        ['name' => 'grid.size', 'role' => 'Nombre de valeurs de la grille (20 par défaut, non modifié ici).', 'effect_if_increased' => 'Courbe plus fine, calcul plus long.', 'starting_value' => '20'],
                        ['name' => 'ntree', 'role' => 'Nombre d’arbres de la forêt.', 'effect_if_increased' => 'Prédictions plus stables.', 'starting_value' => '300'],
                    ],
                ],
            ],
        ],

        // 10. Comparer des modèles statistiquement.
        [
            'slug' => 'comparer-modeles-tests-apparies',
            'title' => 'Comparer des modèles statistiquement : tests appariés sur les plis de validation',
            'level' => 'avance',
            'summary' => 'Décider si un modèle est vraiment meilleur qu’un autre en comparant leurs scores pli par pli, avec un test apparié corrigé pour la dépendance entre plis.',
            'principle' => 'Deux modèles évalués par validation croisée donnent deux séries de scores, par exemple 50 AUC chacun (10 plis répétés 5 fois). Si les deux modèles sont évalués sur exactement les mêmes plis, les scores sont appariés : on peut regarder la différence pli par pli, ce qui élimine la variabilité due à la difficulté de chaque pli. Le test t apparié classique sur ces différences est pourtant trop optimiste : les plis partagent une grande partie de leurs données d’apprentissage, donc les différences ne sont pas indépendantes et la variance est sous-estimée. Nadeau et Bengio ont proposé une correction : on multiplie la variance par (1/k + n_test/n_app) au lieu de 1/k, ce qui élargit l’intervalle de confiance. Le test de Wilcoxon apparié évite l’hypothèse de normalité des différences, mais pas le problème de dépendance. Enfin, une différence significative n’est utile que si elle est assez grande pour compter en pratique.',
            'when_to_use' => [
                'Vous hésitez entre deux modèles dont les scores moyens en validation croisée sont proches.',
                'Vous devez justifier dans un rapport qu’un modèle plus complexe apporte un gain réel.',
                'Vous disposez d’un jeu de taille modeste, sans jeu de test séparé assez grand.',
            ],
            'when_to_avoid' => [
                'Les deux modèles n’ont pas été évalués sur les mêmes plis : les scores ne sont pas appariés.',
                'Vous comparez de nombreux modèles : corrigez les tests multiples, ou utilisez une approche globale (Friedman puis Nemenyi).',
                'Vous avez un grand jeu de test indépendant : un test de McNemar ou un bootstrap sur ce test est plus simple.',
            ],
            'result_reading' => 'La première ligne donne l’AUC moyenne de chaque modèle et l’écart moyen. Sur ce jeu, les deux modèles devraient être très proches (AUC autour de 0,98 à 0,99) : c’est le cas typique où un test est utile. Le tableau compare trois tests. Attendez-vous à une p-valeur nettement plus petite pour le t apparié naïf que pour le t corrigé : la correction de Nadeau et Bengio multiplie l’erreur type par environ 3 ici, car avec 50 plis le terme 1/9 l’emporte sur 1/50. Si seul le test naïf est significatif, la conclusion honnête est que la différence n’est pas démontrée. L’intervalle de confiance corrigé de l’écart est la sortie la plus utile : s’il contient 0, aucun modèle n’est clairement meilleur ; s’il est entièrement d’un côté mais très étroit (quelques millièmes d’AUC), la différence est réelle mais sans portée pratique. En R, caret affiche le test naïf avec une correction de Bonferroni, puis le code calcule le test corrigé et Wilcoxon.',
            'report_sentence' => 'Sur 10 plis répétés 5 fois, la régression logistique et la forêt aléatoire obtiennent des AUC moyennes de [a] et [b] ; l’écart de [d] (IC à 95 % corrigé de Nadeau et Bengio : [bornes], p = [p]) ne permet pas de conclure à une différence entre les deux modèles.',
            'common_errors' => [
                'Utiliser un test t apparié classique sur des plis de validation croisée : il conclut trop souvent à une différence.',
                'Comparer des modèles évalués sur des plis différents, ou avec des graines différentes de découpage.',
                'Choisir les hyperparamètres sur les mêmes plis puis tester : le modèle réglé est avantagé ; utilisez une validation croisée imbriquée.',
                'Confondre significativité et importance : un gain de 0,002 d’AUC peut être significatif et inutile.',
                'Multiplier les comparaisons deux à deux sans corriger les tests multiples.',
            ],
            'program_part' => $partieEvaluation,
            'visualization' => 'cross-validation',
            'taxonomies' => ['domaine-evaluation', 'objectif-classification', 'etape-evaluer', 'outil-scikit-learn', 'outil-scipy', 'outil-caret'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn-scipy',
                    'language' => 'python',
                    'executed' => false,
                    'libraries' => ['numpy', 'pandas', 'scipy', 'scikit-learn'],
                    'target_versions' => ['Python 3.13', 'NumPy 2.4', 'pandas 3.0', 'SciPy 1.17', 'scikit-learn 1.9'],
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from scipy import stats
from sklearn.ensemble import RandomForestClassifier
from sklearn.linear_model import LogisticRegression
from sklearn.model_selection import RepeatedStratifiedKFold, cross_val_score
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler

cancer = pd.read_csv("cancer_sein.csv")
variables = ["mean_radius", "mean_texture", "mean_concave_points", "worst_area", "worst_smoothness"]
X = cancer[variables]
y = (cancer["diagnostic"] == "maligne").astype(int)

# Les mêmes 50 plis (10 plis x 5 répétitions) pour les deux modèles : comparaison appariée.
plis = RepeatedStratifiedKFold(n_splits=10, n_repeats=5, random_state=42)
logistique = make_pipeline(StandardScaler(), LogisticRegression(max_iter=1000))
foret = RandomForestClassifier(n_estimators=300, max_features=2, random_state=42)
auc_log = cross_val_score(logistique, X, y, cv=plis, scoring="roc_auc")
auc_rf = cross_val_score(foret, X, y, cv=plis, scoring="roc_auc")
d = auc_log - auc_rf  # Une différence d'AUC par pli.
print(f"AUC moyenne : logistique {auc_log.mean():.4f}, forêt {auc_rf.mean():.4f}, écart {d.mean():+.4f}")

# 1) Test t apparié naïf : trop optimiste, les plis partagent leurs données d'apprentissage.
t_naif, p_naif = stats.ttest_rel(auc_log, auc_rf)

# 2) Test t corrigé de Nadeau et Bengio : variance gonflée du rapport test / apprentissage (1/9).
k = len(d)
erreur_type = np.sqrt((1 / k + 1 / 9) * d.var(ddof=1))
t_corr = d.mean() / erreur_type
p_corr = 2 * stats.t.sf(abs(t_corr), df=k - 1)

# 3) Wilcoxon apparié : ne suppose pas la normalité des différences (mais garde la dépendance).
w, p_wil = stats.wilcoxon(auc_log, auc_rf)
print(pd.DataFrame({"statistique": [t_naif, t_corr, w], "p_valeur": [p_naif, p_corr, p_wil]},
                   index=["t apparié naïf", "t corrigé", "Wilcoxon apparié"]).round(4))
marge = stats.t.ppf(0.975, df=k - 1) * erreur_type
print(f"IC 95 % corrigé de l'écart : [{d.mean() - marge:.4f} ; {d.mean() + marge:.4f}]")
PY,
                    'explanations' => [
                        ['title' => 'Importer et charger', 'explanation' => 'On garde 5 mesures de tumeur pour deux modèles comparables et rapides. La cible vaut 1 pour une tumeur maligne.', 'line_start' => 1, 'line_end' => 13],
                        ['title' => 'Évaluer les deux modèles sur les mêmes plis', 'explanation' => 'RepeatedStratifiedKFold avec une graine fixe produit exactement le même découpage à chaque appel : les deux cross_val_score voient les mêmes 50 plis. d contient donc 50 différences appariées d’AUC.', 'line_start' => 15, 'line_end' => 22],
                        ['title' => 'Test t apparié naïf', 'explanation' => 'ttest_rel teste si la moyenne des différences est nulle en supposant les 50 différences indépendantes, ce qui est faux ici. Il sert de point de comparaison.', 'line_start' => 24, 'line_end' => 25],
                        ['title' => 'Test t corrigé', 'explanation' => 'Avec 10 plis, chaque test contient 1/10 des données et chaque apprentissage 9/10 : le rapport vaut 1/9. La variance des différences est multipliée par (1/k + 1/9) au lieu de 1/k, puis on calcule la statistique t et la p-valeur bilatérale avec k - 1 degrés de liberté.', 'line_start' => 27, 'line_end' => 31],
                        ['title' => 'Wilcoxon et synthèse', 'explanation' => 'Le test de Wilcoxon apparié compare les rangs des différences. Les trois statistiques et p-valeurs sont rangées dans un tableau. L’intervalle de confiance corrigé de l’écart moyen est enfin calculé avec la même erreur type.', 'line_start' => 33, 'line_end' => 38],
                    ],
                    'parameters' => [
                        ['name' => 'n_splits', 'role' => 'Nombre de plis par répétition.', 'effect_if_increased' => 'Le rapport test / apprentissage diminue (1/(k-1)), et la correction aussi.', 'starting_value' => '10'],
                        ['name' => 'n_repeats', 'role' => 'Nombre de répétitions de la validation croisée.', 'effect_if_increased' => 'Moyenne plus stable ; la correction empêche d’obtenir une significativité artificielle.', 'starting_value' => '5 à 10'],
                        ['name' => 'scoring', 'role' => 'Métrique comparée.', 'effect_if_increased' => 'Choisissez celle qui compte pour la décision (AUC, F1, coût).', 'starting_value' => 'roc_auc'],
                        ['name' => 'rapport 1/9', 'role' => 'n_test / n_app dans la correction de Nadeau et Bengio.', 'effect_if_increased' => 'Avec 5 plis, il vaut 1/4 : intervalle plus large.', 'starting_value' => '1/(n_splits - 1)'],
                    ],
                ],
                [
                    'slug' => 'r-caret',
                    'language' => 'r',
                    'executed' => false,
                    'libraries' => ['caret', 'randomForest'],
                    'target_versions' => ['R 4.5', 'caret 7.0', 'randomForest 4.7'],
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(caret))
set.seed(42)

cancer <- read.csv("cancer_sein.csv", stringsAsFactors = TRUE)
variables <- c("mean_radius", "mean_texture", "mean_concave_points", "worst_area", "worst_smoothness")
donnees <- cancer[, c(variables, "diagnostic")]

# Les mêmes 50 plis (10 plis x 5 répétitions) pour les deux modèles : comparaison appariée.
plis <- createMultiFolds(donnees$diagnostic, k = 10, times = 5)
controle <- trainControl(method = "repeatedcv", number = 10, repeats = 5, index = plis,
                         classProbs = TRUE, summaryFunction = twoClassSummary)
logistique <- train(diagnostic ~ ., data = donnees, method = "glm", family = binomial,
                    metric = "ROC", trControl = controle)
foret <- train(diagnostic ~ ., data = donnees, method = "rf", metric = "ROC", ntree = 300,
               tuneGrid = data.frame(mtry = 2), trControl = controle)

# 1) Test t apparié naïf, fourni par caret (une différence par pli).
comparaison <- resamples(list(logistique = logistique, foret = foret))
print(summary(diff(comparaison, metric = "ROC")))

# 2) Test t corrigé de Nadeau et Bengio (rapport test / apprentissage = 1/9).
auc_log <- comparaison$values[["logistique~ROC"]]
auc_rf <- comparaison$values[["foret~ROC"]]
d <- auc_log - auc_rf
k <- length(d)
erreur_type <- sqrt((1 / k + 1 / 9) * var(d))
t_corr <- mean(d) / erreur_type
cat("Écart moyen d'AUC :", round(mean(d), 4), "; t corrigé :", round(t_corr, 3),
    "; p :", round(2 * pt(-abs(t_corr), df = k - 1), 4), "\n")
marge <- qt(0.975, df = k - 1) * erreur_type
cat("IC 95 % corrigé :", round(mean(d) - marge, 4), "à", round(mean(d) + marge, 4), "\n")

# 3) Wilcoxon apparié sur les mêmes 50 différences.
print(wilcox.test(auc_log, auc_rf, paired = TRUE, exact = FALSE))
RCODE,
                    'explanations' => [
                        ['title' => 'Charger et préparer', 'explanation' => 'caret pilote l’entraînement et la validation croisée des deux modèles. On garde les mêmes 5 variables qu’en Python, avec le diagnostic en facteur.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Fixer les plis une fois pour toutes', 'explanation' => 'createMultiFolds crée 50 ensembles d’apprentissage stratifiés. Passés dans index, ils imposent les mêmes plis aux deux modèles. twoClassSummary et classProbs = TRUE permettent de calculer l’AUC (colonne ROC).', 'line_start' => 8, 'line_end' => 11],
                        ['title' => 'Entraîner les deux modèles', 'explanation' => 'Une régression logistique (glm) et une forêt aléatoire (rf, avec mtry fixé à 2 pour ne rien régler sur les plis) sont évaluées sur les 50 plis.', 'line_start' => 12, 'line_end' => 15],
                        ['title' => 'Test naïf de caret', 'explanation' => 'resamples aligne les scores des deux modèles pli par pli ; diff calcule les différences et summary affiche leur moyenne et un test t apparié classique (non corrigé).', 'line_start' => 17, 'line_end' => 19],
                        ['title' => 'Test corrigé et intervalle', 'explanation' => 'On extrait les 50 AUC de chaque modèle, puis on applique la correction de Nadeau et Bengio : variance multipliée par (1/k + 1/9). On affiche la statistique, la p-valeur bilatérale et l’intervalle de confiance à 95 % de l’écart.', 'line_start' => 21, 'line_end' => 31],
                        ['title' => 'Wilcoxon apparié', 'explanation' => 'wilcox.test avec paired = TRUE compare les rangs des différences ; exact = FALSE évite un avertissement en cas d’ex aequo.', 'line_start' => 33, 'line_end' => 34],
                    ],
                    'parameters' => [
                        ['name' => 'k / times (createMultiFolds)', 'role' => 'Nombre de plis et de répétitions.', 'effect_if_increased' => 'Plus de répétitions stabilisent la moyenne, sans réduire la correction.', 'starting_value' => '10 et 5'],
                        ['name' => 'index', 'role' => 'Impose le découpage aux deux modèles.', 'effect_if_increased' => 'Sans lui, chaque train tire ses propres plis et l’appariement est perdu.', 'starting_value' => 'plis'],
                        ['name' => 'metric = "ROC"', 'role' => 'Métrique comparée (AUC).', 'effect_if_increased' => 'Sens, Spec sont aussi disponibles avec twoClassSummary.', 'starting_value' => 'ROC'],
                        ['name' => 'mtry', 'role' => 'Nombre de variables tirées à chaque nœud de la forêt.', 'effect_if_increased' => 'Arbres plus semblables entre eux.', 'starting_value' => '2 (environ racine de 5)'],
                    ],
                ],
            ],
        ],

        // 11. Courbes de gain et de lift, coût et seuil.
        [
            'slug' => 'courbes-gain-lift-seuil',
            'title' => 'Courbes de gain et de lift, coût des erreurs et choix du seuil',
            'level' => 'intermediaire',
            'summary' => 'Mesurer combien de cas positifs un modèle permet de trouver en ciblant une part de la population, puis choisir le seuil de décision qui minimise le coût des erreurs.',
            'principle' => 'Un classifieur produit un score (souvent une probabilité). Pour l’utiliser, on trie les individus du score le plus fort au plus faible et on décide jusqu’où agir. La courbe de gain cumulé indique, pour chaque part de la population ciblée (en abscisse), la part des positifs trouvés (en ordonnée) : un modèle utile monte vite au-dessus de la diagonale du hasard. Le lift est le rapport entre ce que trouve le modèle et ce que trouverait un tirage au hasard : un lift de 3 sur les 10 % premiers signifie trois fois plus de positifs qu’en ciblant au hasard. Le choix du seuil dépend ensuite du coût des erreurs. Si rater un positif (faux négatif) coûte C_FN et une fausse alerte (faux positif) coûte C_FP, et si les probabilités sont bien calibrées, le seuil qui minimise le coût est C_FP / (C_FP + C_FN). En pratique, on calcule le coût total pour une grille de seuils sur des données de validation et on garde le seuil le moins coûteux, que l’on vérifie ensuite sur le test.',
            'when_to_use' => [
                'Vous ne pouvez contacter, contrôler ou traiter qu’une partie de la population (campagne marketing, contrôle fiscal, dépistage).',
                'Les erreurs n’ont pas le même coût : rater une fraude ou une maladie coûte bien plus qu’une fausse alerte.',
                'Vous devez expliquer à un métier ce que rapporte le modèle par rapport au hasard.',
            ],
            'when_to_avoid' => [
                'Vous voulez comparer des modèles indépendamment du seuil et des coûts : regardez d’abord l’AUC.',
                'Les probabilités ne sont pas calibrées et vous appliquez directement la formule théorique du seuil : calibrez d’abord ou choisissez le seuil empiriquement.',
                'Les coûts sont inconnus et impossibles à estimer : présentez plutôt la courbe de gain et laissez le métier choisir le volume.',
            ],
            'result_reading' => 'Le tableau par décile a une ligne par dixième de la population de test, trié par score décroissant : effectif, nombre de tumeurs malignes, gain cumulé et lift cumulé. Comme environ 37 % des tumeurs sont malignes, le lift maximal possible est proche de 2,7 : attendez-vous à un lift voisin de cette valeur sur les premiers déciles et à un gain cumulé qui atteint presque 1 vers le 4e ou 5e décile. Le lift cumulé redescend vers 1 au dernier décile, ce qui est normal. Ensuite, le seuil théorique 1/11 (environ 0,091) est comparé au seuil choisi en validation croisée : avec un faux négatif dix fois plus coûteux, les deux doivent être nettement inférieurs à 0,5. Le coût sur le test au seuil choisi doit être plus faible qu’au seuil 0,5, car on accepte quelques fausses alertes pour rater moins de tumeurs malignes. Si le seuil choisi est égal à la borne de la grille (0,02), élargissez la grille ou vérifiez les coûts.',
            'report_sentence' => 'En ciblant les 20 % de tumeurs aux scores les plus élevés, le modèle retrouve [g] % des tumeurs malignes (lift de [l]) ; avec un faux négatif jugé dix fois plus coûteux qu’une fausse alerte, le seuil retenu est [s], ce qui réduit le coût total sur le test de [c1] à [c2].',
            'common_errors' => [
                'Garder le seuil 0,5 par défaut alors que les coûts des erreurs sont très déséquilibrés.',
                'Choisir le seuil sur le jeu de test puis annoncer le coût obtenu sur ce même test : le résultat est optimiste.',
                'Appliquer la formule C_FP / (C_FP + C_FN) à des scores non calibrés (forêts, SVM, boosting).',
                'Comparer des lifts calculés sur des populations de prévalences différentes : le lift maximal dépend de la part de positifs.',
            ],
            'program_part' => $partieEvaluation,
            'visualization' => 'roc-curve',
            'taxonomies' => ['domaine-evaluation', 'objectif-classification', 'etape-evaluer', 'outil-scikit-learn', 'outil-matplotlib', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'executed' => false,
                    'libraries' => ['matplotlib', 'numpy', 'pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.13', 'matplotlib 3.11', 'NumPy 2.4', 'pandas 3.0', 'scikit-learn 1.9'],
                    'code' => <<<'PY'
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
import numpy as np
import pandas as pd
from sklearn.linear_model import LogisticRegression
from sklearn.model_selection import cross_val_predict, train_test_split
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler

cancer = pd.read_csv("cancer_sein.csv")
X = cancer[["mean_radius", "mean_texture", "mean_concave_points", "worst_area", "worst_smoothness"]]
y = (cancer["diagnostic"] == "maligne").astype(int).to_numpy()
X_app, X_test, y_app, y_test = train_test_split(X, y, test_size=0.4, stratify=y, random_state=42)
modele = make_pipeline(StandardScaler(), LogisticRegression(max_iter=1000)).fit(X_app, y_app)
score = modele.predict_proba(X_test)[:, 1]

# Gain et lift cumulés par décile : on trie du score le plus fort au plus faible.
trie = pd.DataFrame({"score": score, "y": y_test}).sort_values("score", ascending=False)
trie["decile"] = np.arange(len(trie)) * 10 // len(trie) + 1
deciles = trie.groupby("decile")["y"].agg(effectif="size", positifs="sum")
deciles["gain_cumule"] = deciles["positifs"].cumsum() / trie["y"].sum()
deciles["lift_cumule"] = deciles["gain_cumule"] / (deciles["effectif"].cumsum() / len(trie))
print(deciles.round(3))

# Coût des erreurs : rater une tumeur maligne (FN) coûte 10, une fausse alerte (FP) coûte 1.
def cout(score, y, seuil, cout_fn=10, cout_fp=1):
    return cout_fn * np.sum((score < seuil) & (y == 1)) + cout_fp * np.sum((score >= seuil) & (y == 0))

seuils = np.round(np.arange(0.02, 0.99, 0.02), 2)
score_val = cross_val_predict(modele, X_app, y_app, cv=5, method="predict_proba")[:, 1]
seuil = seuils[np.argmin([cout(score_val, y_app, s) for s in seuils])]  # Choisi SANS le test.
print("Seuil théorique 1 / (1 + 10) :", round(1 / 11, 3), "; seuil choisi en validation croisée :", seuil)
print("Coût sur le test : seuil 0,5 =", cout(score, y_test, 0.5), "; seuil choisi =", cout(score, y_test, seuil))

part = np.arange(1, len(trie) + 1) / len(trie)
gain = trie["y"].cumsum().to_numpy() / trie["y"].sum()
fig, axes = plt.subplots(1, 2, figsize=(11, 4))
axes[0].plot(part, gain, color="#0891b2")
axes[0].plot([0, 1], [0, 1], "--", color="#64748b")
axes[0].set(title="Gain cumulé (pointillés : hasard)", xlabel="Part de la population ciblée", ylabel="Part des malignes trouvées")
axes[1].plot(part, gain / part, color="#047857")
axes[1].axhline(1, linestyle="--", color="#64748b")
axes[1].set(title="Lift cumulé", xlabel="Part de la population ciblée", ylabel="Lift")
plt.savefig("courbes-gain-lift-seuil-py.png", dpi=110, bbox_inches="tight")
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'cross_val_predict servira à obtenir des scores « hors échantillon » sur l’apprentissage pour choisir le seuil sans toucher au test.', 'line_start' => 1, 'line_end' => 9],
                        ['title' => 'Entraîner et scorer', 'explanation' => 'Une régression logistique sur 5 mesures est entraînée sur 60 % des tumeurs. score contient la probabilité de malignité de chaque tumeur du test (40 %, soit environ 228 tumeurs).', 'line_start' => 11, 'line_end' => 16],
                        ['title' => 'Tableau de gain et de lift', 'explanation' => 'On trie le test par score décroissant et on numérote les déciles de 1 à 10. Pour chaque décile : effectif et nombre de malignes. Le gain cumulé est la part des malignes trouvées jusque-là ; le lift cumulé divise ce gain par la part de population ciblée.', 'line_start' => 18, 'line_end' => 24],
                        ['title' => 'Définir le coût', 'explanation' => 'La fonction cout compte les faux négatifs (malignes sous le seuil) et les faux positifs (bénignes au-dessus) et les pondère par leurs coûts, ici 10 et 1.', 'line_start' => 26, 'line_end' => 28],
                        ['title' => 'Choisir le seuil sans tricher', 'explanation' => 'cross_val_predict produit un score pour chaque tumeur d’apprentissage par un modèle qui ne l’a pas vue. On calcule le coût pour 49 seuils et on garde le moins coûteux. On compare au seuil théorique 1/11 et on mesure le coût sur le test, au seuil 0,5 et au seuil choisi.', 'line_start' => 30, 'line_end' => 34],
                        ['title' => 'Tracer les courbes', 'explanation' => 'part est la part de population ciblée, gain la part de malignes trouvées. Le panneau de gauche compare la courbe de gain à la diagonale du hasard ; celui de droite trace le lift, qui tend vers 1 quand on cible toute la population.', 'line_start' => 36, 'line_end' => 45],
                    ],
                    'parameters' => [
                        ['name' => 'cout_fn / cout_fp', 'role' => 'Coût d’un faux négatif et d’un faux positif.', 'effect_if_increased' => 'Un cout_fn plus élevé abaisse le seuil optimal.', 'starting_value' => 'À fixer avec le métier (10 et 1 ici)'],
                        ['name' => 'seuils', 'role' => 'Grille de seuils testés.', 'effect_if_increased' => 'Une grille plus fine donne un seuil plus précis, avec un risque de surajustement à la validation.', 'starting_value' => 'Pas de 0,02'],
                        ['name' => 'cv (cross_val_predict)', 'role' => 'Nombre de plis pour les scores hors échantillon.', 'effect_if_increased' => 'Scores plus proches de ceux du modèle final, calcul plus long.', 'starting_value' => '5'],
                        ['name' => 'test_size', 'role' => 'Part des données gardée pour le test.', 'effect_if_increased' => 'Courbes de test plus stables, moins de données pour apprendre.', 'starting_value' => '0.3 à 0.4'],
                    ],
                ],
                [
                    'slug' => 'r-base',
                    'language' => 'r',
                    'executed' => false,
                    'libraries' => ['stats', 'graphics'],
                    'target_versions' => ['R 4.5'],
                    'code' => <<<'RCODE'
set.seed(42)
cancer <- read.csv("cancer_sein.csv")
cancer$y <- as.integer(cancer$diagnostic == "maligne")
formule <- y ~ mean_radius + mean_texture + mean_concave_points + worst_area + worst_smoothness
test <- sample(nrow(cancer), round(0.4 * nrow(cancer)))
app <- cancer[-test, ]
essai <- cancer[test, ]
modele <- glm(formule, data = app, family = binomial)
score <- predict(modele, essai, type = "response")

# Gain et lift cumulés par décile : on trie du score le plus fort au plus faible.
y_trie <- essai$y[order(score, decreasing = TRUE)]
decile <- ceiling(seq_along(y_trie) * 10 / length(y_trie))
deciles <- data.frame(effectif = tabulate(decile), positifs = as.vector(tapply(y_trie, decile, sum)))
deciles$gain_cumule <- cumsum(deciles$positifs) / sum(y_trie)
deciles$lift_cumule <- deciles$gain_cumule / (cumsum(deciles$effectif) / length(y_trie))
print(round(deciles, 3))

# Coût : un faux négatif coûte 10, un faux positif 1. Seuil choisi en validation croisée.
cout <- function(score, y, seuil) 10 * sum(score < seuil & y == 1) + sum(score >= seuil & y == 0)
plis <- sample(rep(1:5, length.out = nrow(app)))
score_val <- numeric(nrow(app))
for (p in 1:5) {
  m <- glm(formule, data = app[plis != p, ], family = binomial)
  score_val[plis == p] <- predict(m, app[plis == p, ], type = "response")
}
seuils <- seq(0.02, 0.98, by = 0.02)
seuil <- seuils[which.min(sapply(seuils, function(s) cout(score_val, app$y, s)))]
cat("Seuil théorique 1 / (1 + 10) :", round(1 / 11, 3), "; seuil choisi :", seuil, "\n")
cat("Coût sur le test : seuil 0,5 =", cout(score, essai$y, 0.5), "; seuil choisi =", cout(score, essai$y, seuil), "\n")

part <- seq_along(y_trie) / length(y_trie)
gain <- cumsum(y_trie) / sum(y_trie)
png("courbes-gain-lift-seuil-r.png", width = 1100, height = 450, res = 110)
par(mfrow = c(1, 2))
plot(part, gain, type = "l", col = "#0891b2", lwd = 2, main = "Gain cumulé (pointillés : hasard)",
     xlab = "Part de la population ciblée", ylab = "Part des malignes trouvées")
abline(0, 1, lty = 2, col = "#64748b")
plot(part, gain / part, type = "l", col = "#047857", lwd = 2, main = "Lift cumulé",
     xlab = "Part de la population ciblée", ylab = "Lift")
abline(h = 1, lty = 2, col = "#64748b")
invisible(dev.off())
RCODE,
                    'explanations' => [
                        ['title' => 'Entraîner et scorer', 'explanation' => 'La cible y vaut 1 pour une tumeur maligne. On garde 40 % des tumeurs pour le test, on ajuste une régression logistique (glm binomial) sur le reste et on calcule la probabilité de malignité des tumeurs de test.', 'line_start' => 1, 'line_end' => 9],
                        ['title' => 'Tableau de gain et de lift', 'explanation' => 'On trie les vraies classes par score décroissant et on attribue un décile à chaque position. tabulate compte les effectifs, tapply les malignes par décile ; on en déduit gain et lift cumulés.', 'line_start' => 11, 'line_end' => 17],
                        ['title' => 'Définir le coût', 'explanation' => 'La fonction cout additionne 10 par faux négatif et 1 par faux positif pour un seuil donné.', 'line_start' => 19, 'line_end' => 20],
                        ['title' => 'Scores hors échantillon', 'explanation' => 'Une validation croisée à 5 plis écrite à la main : chaque tumeur d’apprentissage reçoit un score d’un modèle entraîné sans elle. Ces scores servent à choisir le seuil sans regarder le test.', 'line_start' => 21, 'line_end' => 26],
                        ['title' => 'Choisir et vérifier le seuil', 'explanation' => 'On calcule le coût pour chaque seuil de la grille et which.min garde le moins coûteux. On l’affiche à côté du seuil théorique 1/11, puis on compare le coût sur le test au seuil 0,5 et au seuil choisi.', 'line_start' => 27, 'line_end' => 30],
                        ['title' => 'Tracer les courbes', 'explanation' => 'Deux panneaux : gain cumulé comparé à la diagonale du hasard, et lift cumulé comparé à 1. L’image est écrite en PNG puis le fichier est fermé.', 'line_start' => 32, 'line_end' => 42],
                    ],
                    'parameters' => [
                        ['name' => 'coûts (10 et 1)', 'role' => 'Coût d’un faux négatif et d’un faux positif.', 'effect_if_increased' => 'Un coût de faux négatif plus élevé abaisse le seuil.', 'starting_value' => 'À fixer avec le métier'],
                        ['name' => 'seuils', 'role' => 'Grille de seuils testés.', 'effect_if_increased' => 'Grille plus fine, seuil plus précis mais plus sensible au hasard.', 'starting_value' => 'seq(0.02, 0.98, by = 0.02)'],
                        ['name' => 'nombre de plis', 'role' => 'Plis de la validation croisée qui produit les scores de validation.', 'effect_if_increased' => 'Modèles plus proches du modèle final, calcul plus long.', 'starting_value' => '5'],
                        ['name' => 'part du test', 'role' => 'Proportion des tumeurs gardées pour le test.', 'effect_if_increased' => 'Mesures de test plus stables, moins de données d’apprentissage.', 'starting_value' => '0.4'],
                    ],
                ],
            ],
        ],
    ],
    'links' => [
        ['k-means', 'choisir-methode-clustering', 'alternative'],
        ['choisir-methode-clustering', 'k-means', 'suivante'],
        ['choisir-methode-clustering', 'cah', 'suivante'],
        ['choisir-methode-clustering', 'dbscan', 'suivante'],
        ['choisir-methode-clustering', 'melanges-gaussiens-em', 'suivante'],
        ['choisir-methode-clustering', 'evaluer-clustering', 'suivante'],
        ['dbscan', 'choisir-methode-clustering', 'precedente'],
        ['k-medoides-gower', 'k-means', 'alternative'],
        ['k-medoides-gower', 'kmodes-kprototypes', 'alternative'],
        ['k-medoides-gower', 'distances-similarites', 'precedente'],
        ['k-medoides-gower', 'evaluer-clustering', 'suivante'],
        ['afdm', 'k-medoides-gower', 'alternative'],
        ['melanges-gaussiens-em', 'k-means', 'alternative'],
        ['melanges-gaussiens-em', 'choisir-methode-clustering', 'precedente'],
        ['melanges-gaussiens-em', 'evaluer-clustering', 'suivante'],
        ['kmodes-kprototypes', 'k-medoides-gower', 'alternative'],
        ['kmodes-kprototypes', 'acm', 'alternative'],
        ['kmodes-kprototypes', 'k-means', 'precedente'],
        ['tsne-pieges', 'acp', 'precedente'],
        ['tsne-pieges', 'umap', 'alternative'],
        ['tsne-pieges', 'positionnement-multidimensionnel', 'alternative'],
        ['umap', 'tsne-pieges', 'alternative'],
        ['umap', 'acp', 'precedente'],
        ['umap', 'dbscan', 'suivante'],
        ['acp', 'tsne-pieges', 'suivante'],
        ['positionnement-multidimensionnel', 'tsne-pieges', 'alternative'],
        ['regles-association', 'tableaux-croises', 'precedente'],
        ['regles-association', 'khi-deux-independance', 'alternative'],
        ['shap-valeurs', 'importance-variables-permutation', 'precedente'],
        ['shap-valeurs', 'lime-dependance-partielle', 'alternative'],
        ['shap-valeurs', 'random-forest', 'precedente'],
        ['shap-valeurs', 'gradient-boosting', 'precedente'],
        ['importance-variables-permutation', 'shap-valeurs', 'suivante'],
        ['lime-dependance-partielle', 'shap-valeurs', 'alternative'],
        ['lime-dependance-partielle', 'importance-variables-permutation', 'precedente'],
        ['comparer-modeles-tests-apparies', 'validation-croisee', 'precedente'],
        ['comparer-modeles-tests-apparies', 'comparer-modeles', 'precedente'],
        ['comparer-modeles-tests-apparies', 'tests-non-parametriques', 'precedente'],
        ['comparer-modeles', 'comparer-modeles-tests-apparies', 'suivante'],
        ['validation-croisee', 'comparer-modeles-tests-apparies', 'suivante'],
        ['courbes-gain-lift-seuil', 'courbe-roc-auc', 'precedente'],
        ['courbes-gain-lift-seuil', 'matrice-confusion-metriques', 'precedente'],
        ['courbes-gain-lift-seuil', 'calibration-probabilites', 'suivante'],
        ['courbe-roc-auc', 'courbes-gain-lift-seuil', 'suivante'],
    ],
];
