<?php

// Lot 73 : rapport d’EDA automatique, visualisation interactive, MANOVA et analyse multivariée (code non exécuté).

$partieExploration = 'Partie 3 : Préparation et exploration des données';
$partieVisualisation = 'Partie 4 : Visualisation de données';
$partieTests = 'Partie 5 : Statistique descriptive, inférentielle et tests';
$partieMultivariee = 'Partie 6 : Analyse de données multivariée';

return [
    'taxonomies' => [
        ['type' => 'outil', 'name' => 'ydata-profiling', 'slug' => 'outil-ydata-profiling'],
        ['type' => 'outil', 'name' => 'DataExplorer (R)', 'slug' => 'outil-dataexplorer'],
        ['type' => 'outil', 'name' => 'GeoPandas', 'slug' => 'outil-geopandas'],
        ['type' => 'outil', 'name' => 'folium', 'slug' => 'outil-folium'],
        ['type' => 'outil', 'name' => 'sf (R)', 'slug' => 'outil-sf'],
        ['type' => 'outil', 'name' => 'leaflet (R)', 'slug' => 'outil-leaflet'],
        ['type' => 'outil', 'name' => 'semopy', 'slug' => 'outil-semopy'],
        ['type' => 'outil', 'name' => 'pls (R)', 'slug' => 'outil-pls'],
    ],
    'fiches' => [
        [
            'slug' => 'rapport-eda-automatique',
            'title' => 'Rapport d’EDA automatique et ses limites',
            'level' => 'debutant',
            'summary' => 'Produire en quelques lignes un rapport HTML d’exploration (ydata-profiling, DataExplorer), puis vérifier vous-même ce qu’il ne peut pas voir.',
            'principle' => 'L’EDA (exploratory data analysis, analyse exploratoire des données) consiste à faire connaissance avec un jeu de données avant toute modélisation. Des outils comme ydata-profiling en Python ou DataExplorer en R produisent automatiquement une page HTML : dimensions, types, valeurs manquantes, doublons, histogrammes, statistiques descriptives et corrélations, avec des alertes (forte asymétrie, nombreux zéros, colonnes très corrélées). C’est un excellent point de départ, qui fait gagner du temps et évite d’oublier une colonne. Mais le rapport ne connaît ni le métier ni l’origine des données : il ne sait pas qu’une valeur maximale répétée est un plafond de saisie, qu’une moyenne de 1 000 occupants par logement est impossible, ou qu’une variable est un identifiant. Le rapport sert donc à poser des questions ; c’est à vous d’y répondre par des vérifications ciblées.',
            'when_to_use' => [
                'Vous découvrez un jeu de données et voulez une vue d’ensemble de toutes les colonnes en quelques minutes.',
                'Vous devez partager un premier état des lieux avec une personne qui n’écrit pas de code.',
                'Vous voulez repérer rapidement les colonnes à problème (manquants, doublons, asymétrie, corrélations très fortes).',
            ],
            'when_to_avoid' => [
                'Le fichier est très volumineux (millions de lignes, centaines de colonnes) : le calcul complet est long, travaillez sur un échantillon ou en mode minimal.',
                'Les données sont confidentielles : le rapport HTML contient des extraits de lignes et ne doit pas circuler sans contrôle.',
                'Vous attendez du rapport une conclusion : il décrit, il ne remplace ni le contrôle de cohérence ni la connaissance du métier.',
            ],
            'result_reading' => 'Le script écrit un fichier HTML à ouvrir dans un navigateur. Commencez par l’onglet de vue d’ensemble : vous devez retrouver 20 640 lignes et 9 colonnes numériques, sans valeur manquante pour ce jeu. Lisez ensuite les alertes une par une : une colonne signalée comme très asymétrique (pieces_moyennes, population, occupants_moyens) mérite un regard sur ses valeurs extrêmes, et une paire très corrélée (pieces_moyennes et chambres_moyennes, latitude et longitude) annonce de la redondance. Dans les histogrammes, un pic isolé tout à droite de valeur_mediane et de age_median_logement doit vous alerter : les lignes de vérification affichées dans la console donnent la valeur maximale et la part de lignes qui l’atteignent. Si cette part est de quelques pour cent, il s’agit très probablement d’un plafond de saisie (valeur censurée) et non de vraies observations. Enfin, le résumé de pieces_moyennes et occupants_moyens montre si le maximum est plausible pour une moyenne par logement ; un maximum de plusieurs centaines signale des quartiers atypiques (foyers, campus) à examiner.',
            'report_sentence' => null,
            'common_errors' => [
                'Considérer le rapport comme une analyse terminée et passer à la modélisation sans traiter les alertes.',
                'Ignorer un pic à la valeur maximale d’un histogramme, alors qu’il trahit un plafond de saisie qui biaisera un modèle.',
                'Lancer le rapport complet sur un très gros fichier et attendre longtemps, au lieu d’utiliser un échantillon ou le mode minimal.',
                'Lire une forte corrélation du rapport comme une relation de cause à effet.',
                'Diffuser le fichier HTML sans penser qu’il contient des valeurs individuelles des données.',
            ],
            'program_part' => $partieExploration,
            'visualization' => 'missing-values',
            'taxonomies' => ['objectif-decrire', 'domaine-preparation', 'etape-explorer', 'outil-ydata-profiling', 'outil-pandas', 'outil-dataexplorer', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-ydata-profiling',
                    'language' => 'python',
                    'libraries' => ['pandas', 'ydata-profiling'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'ydata-profiling 4.12'],
                    'executed' => false,
                    'code' => <<<'PY'
import pandas as pd
from ydata_profiling import ProfileReport

# Charger les données : 20 640 quartiers californiens, 9 colonnes numériques.
logements = pd.read_csv("logements_californie.csv")
print(logements.shape)

# Construire le rapport automatique (statistiques, histogrammes, corrélations,
# valeurs manquantes, doublons, alertes).
rapport = ProfileReport(
    logements,
    title="Logements californiens : exploration automatique",
    explorative=True,
)

# Écrire une page HTML autonome, à ouvrir dans un navigateur.
rapport.to_file("rapport_logements.html")

# Sur un gros fichier : mode minimal et échantillon pour aller plus vite.
rapide = ProfileReport(logements.sample(5000, random_state=42), minimal=True)
rapide.to_file("rapport_logements_rapide.html")

# Ce que le rapport ne vous dit pas : à vérifier vous-même.
for colonne in ["valeur_mediane", "age_median_logement"]:
    maximum = logements[colonne].max()
    part = (logements[colonne] == maximum).mean()
    print(f"{colonne} : maximum {maximum}, atteint par {part:.1%} des lignes")
print("Lignes en double :", logements.duplicated().sum())
print(logements[["pieces_moyennes", "occupants_moyens"]].describe().round(2))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'pandas lit le fichier ; ProfileReport est la classe de ydata-profiling (anciennement pandas-profiling) qui construit le rapport.', 'line_start' => 1, 'line_end' => 2],
                        ['title' => 'Charger les données', 'explanation' => 'read_csv lit le fichier ; shape affiche le nombre de lignes et de colonnes, premier contrôle que la lecture s’est bien passée.', 'line_start' => 4, 'line_end' => 6],
                        ['title' => 'Construire le rapport', 'explanation' => 'ProfileReport analyse chaque colonne et chaque paire de colonnes. explorative=True ajoute des analyses plus détaillées ; title s’affiche en haut de la page.', 'line_start' => 8, 'line_end' => 14],
                        ['title' => 'Écrire le fichier HTML', 'explanation' => 'to_file produit une page autonome, que l’on ouvre dans un navigateur ou que l’on transmet. Dans un notebook, rapport.to_notebook_iframe() l’affiche directement.', 'line_start' => 16, 'line_end' => 17],
                        ['title' => 'Version rapide', 'explanation' => 'Sur un gros fichier, on profile un échantillon de 5 000 lignes tirées avec une graine fixe, en mode minimal (sans les calculs coûteux de corrélations et d’interactions).', 'line_start' => 19, 'line_end' => 21],
                        ['title' => 'Vérifications ciblées', 'explanation' => 'La boucle mesure la part de lignes au maximum de deux colonnes : une part élevée signale un plafond de saisie, ce que le rapport ne qualifie pas. On compte aussi les doublons et on regarde le résumé de deux moyennes par logement pour juger si les maximums sont plausibles.', 'line_start' => 23, 'line_end' => 29],
                    ],
                    'parameters' => [
                        ['name' => 'title', 'role' => 'Titre affiché en tête du rapport.', 'effect_if_increased' => 'Sans effet sur les calculs ; un titre précis aide à retrouver le bon rapport.', 'starting_value' => 'Nom du jeu et date'],
                        ['name' => 'explorative', 'role' => 'Active des analyses supplémentaires (texte, fichiers, détails des variables).', 'effect_if_increased' => 'True allonge le calcul et le rapport ; False suffit pour un premier aperçu.', 'starting_value' => 'True sur un jeu moyen'],
                        ['name' => 'minimal', 'role' => 'Désactive les calculs les plus coûteux (corrélations, interactions, doublons détaillés).', 'effect_if_increased' => 'True rend le rapport beaucoup plus rapide mais moins complet.', 'starting_value' => 'True au-delà de quelques centaines de milliers de lignes'],
                        ['name' => 'sample(5000, random_state=42)', 'role' => 'Tire un échantillon reproductible de lignes.', 'effect_if_increased' => 'Un échantillon plus grand est plus fidèle mais plus lent ; les valeurs rares peuvent manquer dans un petit échantillon.', 'starting_value' => '5000 à 50000 lignes'],
                    ],
                ],
                [
                    'slug' => 'r-dataexplorer',
                    'language' => 'r',
                    'libraries' => ['DataExplorer'],
                    'target_versions' => ['R 4.4', 'DataExplorer 0.8.3'],
                    'executed' => false,
                    'code' => <<<'RCODE'
library(DataExplorer)

# Charger les données : 20 640 quartiers californiens, 9 colonnes numériques.
logements <- read.csv("logements_californie.csv")

# Premier résumé : lignes, colonnes, types, valeurs manquantes.
print(introduce(logements))
print(plot_missing(logements))

# Rapport complet en HTML : histogrammes, QQ-plots, corrélations, ACP,
# et graphiques croisés avec la variable cible y.
create_report(
  logements,
  output_file = "rapport_logements.html",
  output_dir = getwd(),
  y = "valeur_mediane",
  report_title = "Logements californiens : exploration automatique"
)

# Ce que le rapport ne vous dit pas : à vérifier vous-même.
for (colonne in c("valeur_mediane", "age_median_logement")) {
  maximum <- max(logements[[colonne]])
  part <- mean(logements[[colonne]] == maximum)
  cat(colonne, ": maximum", maximum, "atteint par", round(100 * part, 1), "% des lignes\n")
}
cat("Lignes en double :", sum(duplicated(logements)), "\n")
print(summary(logements[, c("pieces_moyennes", "occupants_moyens")]))
RCODE,
                    'explanations' => [
                        ['title' => 'Charger le package', 'explanation' => 'DataExplorer regroupe des fonctions d’exploration rapide et la génération d’un rapport complet.', 'line_start' => 1, 'line_end' => 1],
                        ['title' => 'Lire le fichier', 'explanation' => 'read.csv lit le fichier placé dans le dossier de travail.', 'line_start' => 3, 'line_end' => 4],
                        ['title' => 'Premier résumé', 'explanation' => 'introduce renvoie un tableau d’une ligne (nombre de lignes, de colonnes, de colonnes continues ou discrètes, de valeurs manquantes) ; plot_missing dessine la part de manquants par colonne. Dans un script lancé avec Rscript, les graphiques vont dans le fichier Rplots.pdf.', 'line_start' => 6, 'line_end' => 8],
                        ['title' => 'Générer le rapport', 'explanation' => 'create_report écrit une page HTML qui enchaîne toutes les analyses. y désigne la variable cible : le rapport ajoute alors des boîtes à moustaches et des nuages de points croisés avec elle. Le rendu passe par rmarkdown, qui doit être installé.', 'line_start' => 10, 'line_end' => 18],
                        ['title' => 'Vérifications ciblées', 'explanation' => 'Comme en Python, on mesure la part de lignes au maximum (plafond de saisie probable), on compte les doublons et on regarde si les maximums des moyennes par logement sont plausibles.', 'line_start' => 20, 'line_end' => 27],
                    ],
                    'parameters' => [
                        ['name' => 'output_file', 'role' => 'Nom du fichier HTML produit.', 'effect_if_increased' => 'Sans effet sur le contenu.', 'starting_value' => '"rapport_logements.html"'],
                        ['name' => 'output_dir', 'role' => 'Dossier où le rapport est écrit.', 'effect_if_increased' => 'Par défaut, le dossier de travail ; précisez-le pour retrouver le fichier.', 'starting_value' => 'getwd()'],
                        ['name' => 'y', 'role' => 'Variable cible du projet, croisée avec toutes les autres.', 'effect_if_increased' => 'Sans y, le rapport reste univarié et ne montre pas les liens avec la cible.', 'starting_value' => 'La variable à prédire'],
                        ['name' => 'report_title', 'role' => 'Titre affiché en tête du rapport.', 'effect_if_increased' => 'Sans effet sur les calculs.', 'starting_value' => 'Nom du jeu et date'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'graphiques-interactifs',
            'title' => 'Graphiques interactifs avec plotly',
            'level' => 'debutant',
            'summary' => 'Créer des graphiques que l’on peut survoler, zoomer et filtrer, puis les enregistrer en page HTML, avec plotly en Python et en R.',
            'principle' => 'Un graphique statique (une image) montre tout d’un coup ; un graphique interactif laisse le lecteur explorer : l’infobulle affiche les valeurs exactes d’un point au survol, la molette ou la sélection zoome sur une zone, un clic sur la légende masque un groupe. plotly produit ces graphiques sous forme de page web (HTML et JavaScript), lisible dans n’importe quel navigateur sans Python ni R. En Python, le module plotly.express construit un graphique complet en une instruction à partir d’un tableau. En R, plot_ly fait de même, et ggplotly transforme directement un graphique ggplot2 déjà écrit. Les règles d’un bon graphique restent les mêmes : un titre qui dit ce qu’il faut retenir, des axes nommés avec leur unité, peu de couleurs.',
            'when_to_use' => [
                'Le graphique sera lu à l’écran (notebook, page web, tableau de bord) et le lecteur doit pouvoir identifier un point précis.',
                'Les données contiennent beaucoup de points ou de groupes, et le zoom ou le masquage de groupes aide à les lire.',
                'Vous explorez un jeu de données et voulez retrouver rapidement l’individu qui se cache derrière un point atypique.',
            ],
            'when_to_avoid' => [
                'Le graphique est destiné à un rapport imprimé ou à un PDF : une image statique soignée est plus adaptée.',
                'Le message tient en un seul chiffre ou une seule comparaison : l’interactivité n’apporte rien et distrait.',
                'Le jeu compte des centaines de milliers de points : la page devient lourde, agrégez ou échantillonnez d’abord.',
            ],
            'result_reading' => 'Le script ne dessine rien dans la console : il écrit deux fichiers HTML (iris_nuage.html et iris_boites.html) à ouvrir dans un navigateur. Sur le nuage, vous devez voir trois groupes de couleur : setosa isolée en bas à gauche (pétales courts et étroits), versicolor et virginica plus proches, qui se chevauchent un peu. En survolant un point, l’infobulle affiche l’espèce, les deux dimensions du pétale et les dimensions du sépale. Un clic sur une espèce dans la légende la masque, un double-clic l’isole ; un glisser-déposer zoome, un double-clic sur le fond revient à la vue complète. Sur les boîtes à moustaches, chaque fleur est aussi dessinée en point ; l’infobulle de la boîte donne la médiane, les quartiles et les moustaches. Si la page reste blanche, vérifiez la connexion Internet : avec include_plotlyjs="cdn" en Python ou selfcontained = FALSE en R, la librairie JavaScript n’est pas intégrée au fichier.',
            'report_sentence' => null,
            'common_errors' => [
                'Envoyer un fichier HTML qui dépend d’un dossier annexe ou d’une connexion (cdn) à quelqu’un qui l’ouvre hors ligne.',
                'Garder les noms de colonnes bruts dans les axes et l’infobulle au lieu de libellés lisibles avec unités.',
                'Afficher des dizaines de milliers de points sans échantillonner : la page devient lente.',
                'Utiliser l’interactivité pour cacher l’absence de message : le titre doit toujours dire ce qu’il faut retenir.',
            ],
            'program_part' => $partieVisualisation,
            'visualization' => null,
            'taxonomies' => ['domaine-visualisation', 'objectif-visualiser', 'etape-explorer', 'outil-plotly', 'outil-pandas', 'outil-ggplot2'],
            'variants' => [
                [
                    'slug' => 'python-plotly',
                    'language' => 'python',
                    'libraries' => ['pandas', 'plotly'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'plotly 5.24'],
                    'executed' => false,
                    'code' => <<<'PY'
import pandas as pd
import plotly.express as px

iris = pd.read_csv("iris.csv")
couleurs = ["#0891b2", "#047857", "#c2410c"]

# Nuage de points : chaque point est une fleur, l'infobulle donne les sépales.
fig = px.scatter(
    iris,
    x="longueur_petale",
    y="largeur_petale",
    color="espece",
    symbol="espece",
    hover_data=["longueur_sepale", "largeur_sepale"],
    color_discrete_sequence=couleurs,
    labels={
        "longueur_petale": "Longueur du pétale (cm)",
        "largeur_petale": "Largeur du pétale (cm)",
        "espece": "Espèce",
    },
    title="Les trois espèces se séparent nettement sur les pétales",
    template="simple_white",
)
fig.update_traces(marker={"size": 8, "opacity": 0.8})
fig.write_html("iris_nuage.html", include_plotlyjs="cdn")

# Boîtes à moustaches avec tous les points : survol, zoom, clic sur la légende.
fig2 = px.box(
    iris,
    x="espece",
    y="longueur_petale",
    color="espece",
    points="all",
    color_discrete_sequence=couleurs,
    labels={"espece": "Espèce", "longueur_petale": "Longueur du pétale (cm)"},
    title="Setosa a des pétales nettement plus courts",
)
fig2.write_html("iris_boites.html", include_plotlyjs="cdn")

# Dans un notebook Jupyter, fig.show() affiche le graphique directement.
PY,
                    'explanations' => [
                        ['title' => 'Charger les données et la palette', 'explanation' => 'plotly.express (abrégé px) est l’interface rapide de plotly. On lit iris.csv et on fixe trois couleurs, une par espèce.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Construire le nuage de points', 'explanation' => 'px.scatter prend le tableau et les noms de colonnes. color et symbol distinguent les espèces ; hover_data ajoute les sépales dans l’infobulle ; labels remplace les noms de colonnes par des libellés lisibles ; template="simple_white" donne un fond blanc sobre.', 'line_start' => 7, 'line_end' => 23],
                        ['title' => 'Régler les points et enregistrer', 'explanation' => 'update_traces modifie tous les points (taille, transparence pour voir les superpositions). write_html écrit la page ; include_plotlyjs="cdn" charge la librairie depuis Internet, ce qui garde un fichier léger.', 'line_start' => 24, 'line_end' => 25],
                        ['title' => 'Boîtes à moustaches interactives', 'explanation' => 'px.box dessine une boîte par espèce ; points="all" superpose chaque fleur, ce qui montre l’effectif et la répartition réelle des valeurs.', 'line_start' => 27, 'line_end' => 38],
                        ['title' => 'Afficher dans un notebook', 'explanation' => 'Dans Jupyter ou VS Code, fig.show() affiche le graphique sous la cellule ; dans un script, on préfère le fichier HTML.', 'line_start' => 40, 'line_end' => 40],
                    ],
                    'parameters' => [
                        ['name' => 'hover_data', 'role' => 'Colonnes ajoutées à l’infobulle.', 'effect_if_increased' => 'Plus de colonnes donnent plus de contexte mais une infobulle chargée.', 'starting_value' => '2 ou 3 colonnes utiles'],
                        ['name' => 'labels', 'role' => 'Libellés lisibles pour les axes, la légende et l’infobulle.', 'effect_if_increased' => 'Sans effet sur les données ; indispensable pour un lecteur extérieur.', 'starting_value' => 'Toutes les colonnes affichées'],
                        ['name' => 'opacity', 'role' => 'Transparence des points.', 'effect_if_increased' => 'Proche de 1, les points superposés se masquent ; plus bas, les zones denses apparaissent plus foncées.', 'starting_value' => '0.8 (0.3 pour beaucoup de points)'],
                        ['name' => 'points', 'role' => 'Affichage des observations sur les boîtes.', 'effect_if_increased' => '"all" montre tous les points, "outliers" seulement les valeurs extrêmes, False aucun.', 'starting_value' => '"all" sous quelques centaines de points'],
                        ['name' => 'include_plotlyjs', 'role' => 'Manière d’inclure la librairie JavaScript dans le fichier.', 'effect_if_increased' => 'True intègre la librairie (fichier de plusieurs Mo, lisible hors ligne) ; "cdn" la charge depuis Internet.', 'starting_value' => '"cdn"'],
                    ],
                ],
                [
                    'slug' => 'r-plotly',
                    'language' => 'r',
                    'libraries' => ['plotly', 'htmlwidgets', 'ggplot2'],
                    'target_versions' => ['R 4.4', 'plotly 4.10', 'htmlwidgets 1.6', 'ggplot2 3.5'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(plotly))
library(htmlwidgets)
library(ggplot2)

iris_df <- read.csv("iris.csv")
couleurs <- c("#0891b2", "#047857", "#c2410c")

# Nuage de points : chaque point est une fleur, l'infobulle donne les sépales.
fig <- plot_ly(
  data = iris_df,
  x = ~longueur_petale,
  y = ~largeur_petale,
  color = ~espece,
  colors = couleurs,
  type = "scatter",
  mode = "markers",
  marker = list(size = 8, opacity = 0.8),
  text = ~paste("Sépale :", longueur_sepale, "x", largeur_sepale, "cm"),
  hoverinfo = "text+x+y"
)
fig <- layout(
  fig,
  title = "Les trois espèces se séparent nettement sur les pétales",
  xaxis = list(title = "Longueur du pétale (cm)"),
  yaxis = list(title = "Largeur du pétale (cm)"),
  legend = list(title = list(text = "Espèce"))
)
saveWidget(fig, "iris_nuage.html", selfcontained = FALSE)

# Rendre interactif un graphique ggplot2 déjà écrit.
boites <- ggplot(iris_df, aes(x = espece, y = longueur_petale, fill = espece)) +
  geom_boxplot() +
  scale_fill_manual(values = couleurs) +
  labs(x = "Espèce", y = "Longueur du pétale (cm)",
       title = "Setosa a des pétales nettement plus courts") +
  theme_minimal()
fig2 <- ggplotly(boites)
saveWidget(fig2, "iris_boites.html", selfcontained = FALSE)
RCODE,
                    'explanations' => [
                        ['title' => 'Charger les packages et les données', 'explanation' => 'plotly fournit plot_ly et ggplotly ; htmlwidgets enregistre le graphique en HTML. Les trois couleurs de la charte sont gardées dans un vecteur.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Construire le nuage de points', 'explanation' => 'plot_ly utilise des formules (~colonne) pour désigner les colonnes. color colore par espèce avec la palette colors ; text compose le texte de l’infobulle et hoverinfo indique ce qu’elle affiche.', 'line_start' => 8, 'line_end' => 20],
                        ['title' => 'Titres et légende', 'explanation' => 'layout règle le titre, les libellés des axes et le titre de la légende.', 'line_start' => 21, 'line_end' => 27],
                        ['title' => 'Enregistrer la page', 'explanation' => 'saveWidget écrit le fichier HTML. selfcontained = FALSE place les librairies JavaScript dans un dossier iris_nuage_files à côté du fichier, sans avoir besoin de pandoc ; envoyez les deux ensemble.', 'line_start' => 28, 'line_end' => 28],
                        ['title' => 'Convertir un graphique ggplot2', 'explanation' => 'On écrit un graphique ggplot2 classique, puis ggplotly le traduit en graphique interactif, avec infobulles et zoom, sans rien réécrire.', 'line_start' => 30, 'line_end' => 38],
                    ],
                    'parameters' => [
                        ['name' => 'colors', 'role' => 'Palette utilisée pour la variable passée à color.', 'effect_if_increased' => 'Un vecteur de la longueur du nombre de groupes donne une couleur fixe par groupe.', 'starting_value' => 'Couleurs de la charte'],
                        ['name' => 'mode', 'role' => 'Forme du tracé pour type = "scatter".', 'effect_if_increased' => '"lines" relie les points, "lines+markers" fait les deux.', 'starting_value' => '"markers"'],
                        ['name' => 'hoverinfo', 'role' => 'Informations affichées au survol.', 'effect_if_increased' => '"text" seul n’affiche que le texte personnalisé ; "none" supprime l’infobulle.', 'starting_value' => '"text+x+y"'],
                        ['name' => 'selfcontained', 'role' => 'Intègre ou non les librairies dans un seul fichier.', 'effect_if_increased' => 'TRUE donne un fichier unique, mais exige pandoc installé.', 'starting_value' => 'FALSE'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'cartes-geographiques',
            'title' => 'Cartes : choroplèthes et points géolocalisés',
            'level' => 'intermediaire',
            'summary' => 'Placer des observations sur une carte et colorer des zones selon une valeur agrégée, avec geopandas et folium en Python, sf et leaflet en R.',
            'principle' => 'Deux grands types de cartes servent en analyse de données. La carte de points place chaque observation à ses coordonnées (longitude, latitude) : elle montre où se trouvent les données. La carte choroplèthe colore des zones (pays, départements, comtés) selon une valeur agrégée par zone, par exemple une médiane : elle compare des territoires. Pour passer des points aux zones, on fait une jointure spatiale : chaque point reçoit la zone dont le polygone le contient. Les contours des zones viennent d’un fichier géographique (GeoJSON ou shapefile), et toutes les couches doivent utiliser le même système de coordonnées (CRS), ici EPSG:4326, c’est-à-dire des degrés de longitude et de latitude. Les librairies folium (Python) et leaflet (R) produisent des cartes web interactives sur un fond de carte.',
            'when_to_use' => [
                'Vos données contiennent des coordonnées ou un code de territoire, et la localisation fait partie de la question.',
                'Vous voulez comparer des territoires sur un indicateur (taux, médiane, densité).',
                'Vous cherchez des regroupements spatiaux visibles seulement sur une carte (côte, grandes villes).',
            ],
            'when_to_avoid' => [
                'Vous colorez des zones selon un effectif brut : les grandes zones peuplées dominent toujours, rapportez plutôt à la population ou à la surface.',
                'Certaines zones contiennent très peu d’observations : leur couleur repose sur un chiffre instable.',
                'La localisation n’apporte rien à la question : un diagramme en barres trié par zone sera plus lisible.',
            ],
            'result_reading' => 'La console affiche d’abord les comtés classés par valeur médiane décroissante, avec le nombre de quartiers de chaque comté. Vérifiez que la somme des quartiers est proche de 20 640 : un écart important veut dire que des points sont tombés hors des polygones (CRS différents, longitude et latitude inversées). Le fichier carte_logements.html s’ouvre dans un navigateur : les comtés les plus foncés sont les plus chers. On s’attend à voir les comtés côtiers de la baie de San Francisco et de Los Angeles plus foncés que ceux de l’intérieur. Les points orange montrent l’échantillon de quartiers, très concentrés autour des grandes villes. Un comté gris n’a aucun quartier dans les données. Un comté peu foncé mais avec peu de quartiers ne doit pas être sur-interprété.',
            'report_sentence' => null,
            'common_errors' => [
                'Superposer deux couches dans des systèmes de coordonnées différents : les points tombent à côté des polygones.',
                'Inverser longitude et latitude : points_from_xy et coords attendent la longitude (x) en premier.',
                'Utiliser une palette arc-en-ciel pour une valeur continue au lieu d’une palette d’une seule teinte, du clair au foncé.',
                'Oublier de rapporter un effectif à la population ou à la surface avant de colorer les zones.',
                'Afficher tous les points d’un grand jeu sur une carte web, ce qui rend la page très lente.',
            ],
            'program_part' => $partieVisualisation,
            'visualization' => null,
            'taxonomies' => ['domaine-visualisation', 'objectif-visualiser', 'etape-explorer', 'outil-geopandas', 'outil-folium', 'outil-pandas', 'outil-sf', 'outil-leaflet', 'outil-dplyr'],
            'variants' => [
                [
                    'slug' => 'python-geopandas-folium',
                    'language' => 'python',
                    'libraries' => ['pandas', 'geopandas', 'folium'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'geopandas 1.0', 'folium 0.18'],
                    'executed' => false,
                    'code' => <<<'PY'
import folium
import geopandas as gpd
import pandas as pd

logements = pd.read_csv("logements_californie.csv")
# Transformer chaque ligne en point géographique (longitude, latitude en degrés).
points = gpd.GeoDataFrame(
    logements,
    geometry=gpd.points_from_xy(logements["longitude"], logements["latitude"]),
    crs="EPSG:4326",
)

# Contours des comtés : fichier GeoJSON téléchargé à part (colonne "name").
comtes = gpd.read_file("comtes_californie.geojson").to_crs("EPSG:4326")

# Jointure spatiale : chaque quartier reçoit le comté qui le contient.
jointure = gpd.sjoin(points, comtes[["name", "geometry"]], how="inner", predicate="within")
par_comte = jointure.groupby("name", as_index=False).agg(
    valeur=("valeur_mediane", "median"),
    quartiers=("valeur_mediane", "size"),
)
print(par_comte.sort_values("valeur", ascending=False).head())
print("Quartiers placés dans un comté :", par_comte["quartiers"].sum())

# Carte interactive : fond de carte, puis couche choroplèthe par comté.
carte = folium.Map(location=[37.5, -119.5], zoom_start=6, tiles="cartodbpositron")
folium.Choropleth(
    geo_data=comtes[["name", "geometry"]],
    data=par_comte,
    columns=["name", "valeur"],
    key_on="feature.properties.name",
    fill_color="Blues",
    fill_opacity=0.7,
    line_opacity=0.3,
    nan_fill_color="lightgrey",
    legend_name="Valeur médiane des logements (centaines de milliers de dollars)",
).add_to(carte)

# Couche de points : un échantillon de 500 quartiers pour garder une page légère.
echantillon = logements.sample(500, random_state=42)
for _, ligne in echantillon.iterrows():
    folium.CircleMarker(location=[ligne["latitude"], ligne["longitude"]], radius=2,
                        color="#c2410c", fill=True,
                        tooltip=f"Valeur : {ligne['valeur_mediane']:.2f}").add_to(carte)
carte.save("carte_logements.html")
PY,
                    'explanations' => [
                        ['title' => 'Créer les points', 'explanation' => 'points_from_xy fabrique un point par ligne à partir de la longitude (x) puis de la latitude (y). crs="EPSG:4326" déclare que ces coordonnées sont des degrés, le système du GPS.', 'line_start' => 1, 'line_end' => 11],
                        ['title' => 'Lire les contours des comtés', 'explanation' => 'read_file lit un GeoJSON ou un shapefile, à télécharger sur un portail de données ouvertes (une ligne par comté). to_crs le convertit dans le même système que les points. Adaptez "name" au nom réel de la colonne du fichier.', 'line_start' => 13, 'line_end' => 14],
                        ['title' => 'Jointure spatiale et agrégation', 'explanation' => 'sjoin associe à chaque point le comté qui le contient (predicate="within") ; how="inner" écarte les points hors de tout comté. On calcule ensuite, par comté, la médiane de la valeur et le nombre de quartiers, puis on contrôle le total.', 'line_start' => 16, 'line_end' => 23],
                        ['title' => 'Couche choroplèthe', 'explanation' => 'folium.Map crée la carte centrée sur la Californie. Choropleth relie le tableau par_comte aux polygones grâce à key_on (la propriété name de chaque comté) et colore selon la colonne valeur avec la palette Blues.', 'line_start' => 25, 'line_end' => 37],
                        ['title' => 'Couche de points et enregistrement', 'explanation' => 'On ajoute 500 quartiers tirés avec une graine fixe, chacun sous forme de petit cercle avec une infobulle. save écrit une page HTML autonome.', 'line_start' => 39, 'line_end' => 45],
                    ],
                    'parameters' => [
                        ['name' => 'crs', 'role' => 'Système de coordonnées des géométries.', 'effect_if_increased' => 'Un CRS faux ou différent entre couches décale ou fait disparaître les points.', 'starting_value' => '"EPSG:4326"'],
                        ['name' => 'predicate', 'role' => 'Relation spatiale utilisée par la jointure.', 'effect_if_increased' => '"intersects" garde aussi les points posés sur une frontière, qui peuvent alors compter deux fois.', 'starting_value' => '"within"'],
                        ['name' => 'key_on', 'role' => 'Chemin de la propriété du GeoJSON qui sert de clé de jointure.', 'effect_if_increased' => 'Une clé qui ne correspond pas laisse toute la carte en gris.', 'starting_value' => '"feature.properties.name"'],
                        ['name' => 'fill_color', 'role' => 'Palette ColorBrewer de la choroplèthe.', 'effect_if_increased' => 'Une palette d’une teinte (Blues, Greens) convient à une valeur continue ; une palette divergente (RdBu) à un écart autour d’une référence.', 'starting_value' => '"Blues"'],
                        ['name' => 'zoom_start', 'role' => 'Niveau de zoom initial.', 'effect_if_increased' => 'Plus grand, la carte s’ouvre plus près du centre.', 'starting_value' => '6 pour un État'],
                    ],
                ],
                [
                    'slug' => 'r-sf-leaflet',
                    'language' => 'r',
                    'libraries' => ['sf', 'dplyr', 'leaflet', 'htmlwidgets'],
                    'target_versions' => ['R 4.4', 'sf 1.0', 'dplyr 1.1', 'leaflet 2.2', 'htmlwidgets 1.6'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(sf))
suppressPackageStartupMessages(library(dplyr))
library(leaflet)
library(htmlwidgets)

logements <- read.csv("logements_californie.csv")
# Transformer chaque ligne en point géographique (longitude, latitude en degrés).
points <- st_as_sf(logements, coords = c("longitude", "latitude"), crs = 4326, remove = FALSE)

# Contours des comtés : fichier GeoJSON téléchargé à part (colonne "name").
comtes <- st_transform(st_read("comtes_californie.geojson", quiet = TRUE), 4326)

# Jointure spatiale : chaque quartier reçoit le comté qui le contient.
par_comte <- st_join(points, comtes["name"], join = st_within) |>
  st_drop_geometry() |>
  filter(!is.na(name)) |>
  group_by(name) |>
  summarise(valeur = median(valeur_mediane), quartiers = n())
print(head(arrange(par_comte, desc(valeur))))
cat("Quartiers placés dans un comté :", sum(par_comte$quartiers), "\n")
comtes <- left_join(comtes, par_comte, by = "name")

# Palette continue : du bleu clair (faible valeur) au bleu foncé.
palette <- colorNumeric("Blues", domain = comtes$valeur, na.color = "lightgrey")
set.seed(42)
echantillon <- logements[sample(nrow(logements), 500), ]

carte <- leaflet(comtes) |>
  addProviderTiles(providers$CartoDB.Positron) |>
  addPolygons(fillColor = ~palette(valeur), fillOpacity = 0.7, color = "white", weight = 1,
              label = ~paste0(name, " : ", round(valeur, 2), " (", quartiers, " quartiers)")) |>
  addCircleMarkers(data = echantillon, lng = ~longitude, lat = ~latitude, radius = 2,
                   color = "#c2410c", stroke = FALSE, fillOpacity = 0.6) |>
  addLegend(pal = palette, values = ~valeur, opacity = 0.7,
            title = "Valeur médiane<br>(100 000 $)")
saveWidget(carte, "carte_logements.html", selfcontained = FALSE)
RCODE,
                    'explanations' => [
                        ['title' => 'Créer les points', 'explanation' => 'st_as_sf transforme le tableau en objet spatial : coords indique les colonnes de longitude puis de latitude, crs = 4326 le système GPS, remove = FALSE garde ces colonnes pour la carte.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Lire les contours des comtés', 'explanation' => 'st_read lit le fichier géographique téléchargé à part ; st_transform le convertit dans le même système que les points. Adaptez "name" au nom réel de la colonne.', 'line_start' => 10, 'line_end' => 11],
                        ['title' => 'Jointure spatiale et agrégation', 'explanation' => 'st_join ajoute à chaque point le nom du comté qui le contient. On retire la géométrie (inutile pour un calcul), on écarte les points hors comté, puis on calcule par comté la médiane et le nombre de quartiers. left_join rattache ces chiffres aux polygones.', 'line_start' => 13, 'line_end' => 21],
                        ['title' => 'Palette et échantillon', 'explanation' => 'colorNumeric crée une fonction qui associe une couleur à chaque valeur ; les comtés sans donnée seront gris. On tire 500 quartiers avec une graine fixe.', 'line_start' => 23, 'line_end' => 26],
                        ['title' => 'Construire et enregistrer la carte', 'explanation' => 'leaflet empile les couches : fond de carte, polygones colorés avec une étiquette au survol, cercles pour les quartiers, légende. saveWidget écrit la page HTML.', 'line_start' => 28, 'line_end' => 36],
                    ],
                    'parameters' => [
                        ['name' => 'crs', 'role' => 'Système de coordonnées des points.', 'effect_if_increased' => 'Un CRS différent entre couches empêche la jointure de trouver les comtés.', 'starting_value' => '4326'],
                        ['name' => 'join', 'role' => 'Relation spatiale de la jointure.', 'effect_if_increased' => 'Par défaut st_intersects, qui peut rattacher un point de frontière à deux comtés.', 'starting_value' => 'st_within'],
                        ['name' => 'colorNumeric', 'role' => 'Palette continue appliquée à la valeur.', 'effect_if_increased' => 'colorQuantile ou colorBin découpent en classes, plus robustes aux valeurs extrêmes.', 'starting_value' => '"Blues"'],
                        ['name' => 'fillOpacity', 'role' => 'Opacité du remplissage des polygones.', 'effect_if_increased' => 'Proche de 1, le fond de carte disparaît sous les couleurs.', 'starting_value' => '0.7'],
                        ['name' => 'radius', 'role' => 'Rayon des cercles, en pixels.', 'effect_if_increased' => 'Des cercles plus grands se chevauchent dans les zones denses.', 'starting_value' => '2'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'tableau-de-bord-interactif',
            'title' => 'Tableau de bord interactif : Streamlit et Shiny',
            'level' => 'intermediaire',
            'summary' => 'Construire une petite application web avec filtres, indicateurs clés et graphiques qui se mettent à jour, avec Streamlit en Python et Shiny en R.',
            'principle' => 'Un tableau de bord réunit sur une page quelques indicateurs clés, des graphiques et des filtres que l’utilisateur manipule lui-même. Avec Streamlit (Python), le script est relu de haut en bas à chaque action de l’utilisateur : chaque widget (curseur, liste) renvoie sa valeur courante, et la page se redessine avec les données filtrées. Avec Shiny (R), on sépare l’interface (ui), qui décrit la disposition, et le serveur (server), qui calcule les sorties ; une expression réactive recalcule seulement ce qui dépend du filtre modifié. Dans les deux cas, l’application tourne sur un serveur (votre ordinateur pendant le développement) et s’ouvre dans un navigateur. Un bon tableau de bord répond à une question précise et reste sobre : trois ou quatre indicateurs, deux graphiques, des filtres utiles.',
            'when_to_use' => [
                'Des personnes qui ne codent pas doivent explorer les mêmes données régulièrement, avec leurs propres filtres.',
                'Vous voulez présenter un modèle ou une analyse de façon interactive (choisir un scénario, voir le résultat).',
                'Un rapport statique serait à refaire chaque fois qu’on change de sous-groupe.',
            ],
            'when_to_avoid' => [
                'Une seule figure ou un seul tableau suffit : un rapport ou un graphique interactif HTML est plus simple à diffuser.',
                'Vous n’avez aucun moyen d’héberger l’application (serveur, plateforme) pour vos lecteurs.',
                'Les données sont sensibles et l’application serait accessible sans authentification.',
            ],
            'result_reading' => 'L’application ne s’exécute pas comme un script ordinaire : lancez streamlit run app.py, ou shiny::runApp() dans le dossier de app.R ; une page s’ouvre dans le navigateur (par défaut http://localhost:8501 pour Streamlit). Vous devez voir les filtres à gauche et, à droite, le nombre de quartiers retenus et les médianes, puis un nuage de points de la valeur en fonction du revenu. En élargissant le curseur de revenu, le nombre de quartiers doit augmenter et le nuage s’étendre ; en abaissant l’âge maximal, les quartiers anciens disparaissent. Le nuage montre une relation croissante entre revenu et valeur, avec une ligne horizontale de points en haut : c’est le plafond de la valeur dans les données. Si un filtre ne retient aucun quartier, un message le dit au lieu d’une erreur. Si la page met longtemps à réagir, vérifiez que la lecture du fichier est bien mise en cache.',
            'report_sentence' => null,
            'common_errors' => [
                'Relire le fichier de données à chaque interaction (oublier st.cache_data en Streamlit, lire le fichier dans le serveur en Shiny).',
                'Ne pas prévoir le cas d’un filtre qui ne retient aucune ligne, ce qui affiche une erreur à l’utilisateur.',
                'Afficher des dizaines d’indicateurs et de graphiques sans question claire.',
                'Lancer app.py avec python app.py au lieu de streamlit run app.py.',
            ],
            'program_part' => $partieVisualisation,
            'visualization' => null,
            'taxonomies' => ['domaine-visualisation', 'objectif-visualiser', 'etape-deployer', 'outil-streamlit', 'outil-plotly', 'outil-pandas', 'outil-shiny', 'outil-ggplot2'],
            'variants' => [
                [
                    'slug' => 'python-streamlit',
                    'language' => 'python',
                    'libraries' => ['pandas', 'plotly', 'streamlit'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'plotly 5.24', 'Streamlit 1.40'],
                    'executed' => false,
                    'code' => <<<'PY'
# Fichier app.py. Lancement dans un terminal : streamlit run app.py
import pandas as pd
import plotly.express as px
import streamlit as st

st.set_page_config(page_title="Logements californiens", layout="wide")


@st.cache_data
def charger_donnees():
    return pd.read_csv("logements_californie.csv")


logements = charger_donnees()
st.title("Logements californiens : valeur et revenu")

# Barre latérale : les filtres choisis par l'utilisateur.
st.sidebar.header("Filtres")
revenu_min, revenu_max = st.sidebar.slider(
    "Revenu médian du quartier (dizaines de milliers de dollars)",
    min_value=0.0, max_value=16.0, value=(2.0, 8.0), step=0.5,
)
age_max = st.sidebar.slider("Âge médian maximal des logements (années)", 1, 52, 52)

filtre = logements[
    logements["revenu_median"].between(revenu_min, revenu_max)
    & (logements["age_median_logement"] <= age_max)
]
if filtre.empty:
    st.warning("Aucun quartier ne correspond à ces filtres.")
    st.stop()

# Indicateurs clés, sur une ligne de trois colonnes.
col1, col2, col3 = st.columns(3)
col1.metric("Quartiers retenus", len(filtre))
col2.metric("Valeur médiane (100 000 $)", round(filtre["valeur_mediane"].median(), 2))
col3.metric("Revenu médian (10 000 $)", round(filtre["revenu_median"].median(), 2))

# Graphique interactif et carte, calculés sur les données filtrées.
extrait = filtre.sample(min(len(filtre), 3000), random_state=42)
fig = px.scatter(extrait, x="revenu_median", y="valeur_mediane", opacity=0.3,
                 labels={"revenu_median": "Revenu médian", "valeur_mediane": "Valeur médiane"})
st.plotly_chart(fig, use_container_width=True)
st.map(extrait, latitude="latitude", longitude="longitude", size=200)
st.dataframe(filtre.head(100))
PY,
                    'explanations' => [
                        ['title' => 'Configurer la page', 'explanation' => 'Le fichier se lance avec streamlit run. set_page_config fixe le titre de l’onglet et une mise en page large ; il doit être la première instruction Streamlit.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Charger une seule fois', 'explanation' => 'Streamlit relit tout le script à chaque clic. Le décorateur st.cache_data garde le tableau en mémoire : le fichier n’est lu qu’au premier passage.', 'line_start' => 9, 'line_end' => 15],
                        ['title' => 'Les filtres', 'explanation' => 'st.sidebar place les widgets dans la barre latérale. Un curseur avec une valeur par défaut en tuple (2.0, 8.0) renvoie un intervalle ; le second renvoie un seul nombre.', 'line_start' => 17, 'line_end' => 23],
                        ['title' => 'Filtrer et gérer le cas vide', 'explanation' => 'between garde les revenus dans l’intervalle choisi, combiné avec l’âge maximal. Si rien ne reste, un avertissement s’affiche et st.stop() arrête le script proprement.', 'line_start' => 25, 'line_end' => 31],
                        ['title' => 'Indicateurs clés', 'explanation' => 'st.columns crée trois colonnes ; metric affiche un grand chiffre avec son libellé.', 'line_start' => 33, 'line_end' => 37],
                        ['title' => 'Graphique, carte et tableau', 'explanation' => 'On limite le nuage à 3 000 points tirés avec une graine fixe pour rester fluide. st.plotly_chart intègre un graphique plotly, st.map place les quartiers sur une carte, st.dataframe montre un extrait triable des données filtrées.', 'line_start' => 39, 'line_end' => 45],
                    ],
                    'parameters' => [
                        ['name' => 'layout', 'role' => 'Largeur de la page.', 'effect_if_increased' => '"wide" utilise toute la largeur de l’écran, "centered" une colonne centrale.', 'starting_value' => '"wide" pour un tableau de bord'],
                        ['name' => 'value', 'role' => 'Valeur initiale du curseur ; un tuple crée un curseur à deux poignées.', 'effect_if_increased' => 'Un intervalle initial large montre plus de données dès l’ouverture.', 'starting_value' => '(2.0, 8.0)'],
                        ['name' => 'step', 'role' => 'Pas du curseur.', 'effect_if_increased' => 'Un pas plus grand rend le réglage plus grossier.', 'starting_value' => '0.5'],
                        ['name' => 'sample(min(len(filtre), 3000))', 'role' => 'Nombre maximal de points affichés.', 'effect_if_increased' => 'Plus de points rendent le graphique plus fidèle mais plus lent.', 'starting_value' => '3000'],
                        ['name' => 'use_container_width', 'role' => 'Étire le graphique à la largeur de sa colonne.', 'effect_if_increased' => 'False garde la largeur par défaut de plotly.', 'starting_value' => 'True'],
                    ],
                ],
                [
                    'slug' => 'r-shiny',
                    'language' => 'r',
                    'libraries' => ['shiny', 'ggplot2'],
                    'target_versions' => ['R 4.4', 'shiny 1.9', 'ggplot2 3.5'],
                    'executed' => false,
                    'code' => <<<'RCODE'
# Fichier app.R. Lancement : shiny::runApp() dans le dossier du fichier.
library(shiny)
library(ggplot2)

logements <- read.csv("logements_californie.csv")

# Interface : filtres à gauche, résultats à droite.
ui <- fluidPage(
  titlePanel("Logements californiens : valeur et revenu"),
  sidebarLayout(
    sidebarPanel(
      sliderInput("revenu", "Revenu médian du quartier (10 000 $)",
                  min = 0, max = 16, value = c(2, 8), step = 0.5),
      sliderInput("age_max", "Âge médian maximal des logements (années)",
                  min = 1, max = 52, value = 52)
    ),
    mainPanel(
      textOutput("resume"),
      plotOutput("nuage"),
      tableOutput("apercu")
    )
  )
)

# Serveur : une expression réactive filtre les données à chaque changement.
server <- function(input, output, session) {
  filtre <- reactive({
    d <- subset(logements, revenu_median >= input$revenu[1] &
                  revenu_median <= input$revenu[2] & age_median_logement <= input$age_max)
    validate(need(nrow(d) > 0, "Aucun quartier ne correspond à ces filtres."))
    d
  })
  output$resume <- renderText({
    paste0(nrow(filtre()), " quartiers retenus ; valeur médiane : ",
           round(median(filtre()$valeur_mediane), 2), " (100 000 $)")
  })
  output$nuage <- renderPlot({
    ggplot(filtre(), aes(x = revenu_median, y = valeur_mediane)) +
      geom_point(alpha = 0.2, colour = "#0891b2") +
      labs(x = "Revenu médian", y = "Valeur médiane") +
      theme_minimal()
  })
  output$apercu <- renderTable(head(filtre(), 10))
}
shinyApp(ui, server)
RCODE,
                    'explanations' => [
                        ['title' => 'Charger les données une fois', 'explanation' => 'Le fichier est lu en dehors du serveur : il est chargé une seule fois au démarrage, et non à chaque visiteur ou à chaque clic.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Décrire l’interface', 'explanation' => 'fluidPage organise la page ; sidebarLayout la coupe en une barre latérale (deux curseurs) et une zone principale. Chaque sortie (textOutput, plotOutput, tableOutput) porte un identifiant repris dans le serveur.', 'line_start' => 7, 'line_end' => 23],
                        ['title' => 'Filtrer de façon réactive', 'explanation' => 'reactive crée une expression recalculée seulement quand input$revenu ou input$age_max change. validate et need affichent un message clair si le filtre ne garde aucune ligne.', 'line_start' => 25, 'line_end' => 32],
                        ['title' => 'Calculer les sorties', 'explanation' => 'Chaque render* remplit la sortie de même identifiant : un texte de résumé, un nuage de points ggplot2, les dix premières lignes. On appelle filtre() avec des parenthèses, car c’est une fonction réactive.', 'line_start' => 33, 'line_end' => 44],
                        ['title' => 'Assembler l’application', 'explanation' => 'shinyApp réunit interface et serveur. Pour un tableau de bord sans serveur à maintenir, flexdashboard (document R Markdown) est une alternative plus simple, mais moins interactive.', 'line_start' => 45, 'line_end' => 45],
                    ],
                    'parameters' => [
                        ['name' => 'value', 'role' => 'Valeur initiale des curseurs ; un vecteur de deux nombres crée un intervalle.', 'effect_if_increased' => 'Un intervalle initial large montre plus de données dès l’ouverture.', 'starting_value' => 'c(2, 8)'],
                        ['name' => 'step', 'role' => 'Pas du curseur.', 'effect_if_increased' => 'Un pas plus grand rend le réglage plus grossier.', 'starting_value' => '0.5'],
                        ['name' => 'alpha', 'role' => 'Transparence des points du nuage.', 'effect_if_increased' => 'Proche de 1, les zones denses deviennent une tache uniforme.', 'starting_value' => '0.2'],
                        ['name' => 'head(filtre(), 10)', 'role' => 'Nombre de lignes affichées dans le tableau.', 'effect_if_increased' => 'Plus de lignes allongent la page ; pour un tableau triable, utilisez le package DT.', 'starting_value' => '10'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'manova',
            'title' => 'MANOVA : comparer des groupes sur plusieurs variables',
            'level' => 'intermediaire',
            'summary' => 'Tester si plusieurs variables quantitatives, prises ensemble, diffèrent selon un facteur, avec la trace de Pillai et des ANOVA de suivi.',
            'principle' => 'L’ANOVA compare les moyennes d’une seule variable entre groupes. La MANOVA (analyse de variance multivariée) compare des vecteurs de moyennes : ici les quatre mesures d’une fleur, prises ensemble, selon l’espèce. Elle tient compte des corrélations entre variables et contrôle le risque d’erreur global, ce que ne fait pas une série d’ANOVA séparées. Le test repose sur la comparaison de deux matrices : la dispersion entre les groupes et la dispersion à l’intérieur des groupes. Quatre statistiques résument cette comparaison (lambda de Wilks, trace de Pillai, trace de Hotelling-Lawley, plus grande racine de Roy) ; la trace de Pillai est la plus robuste et la plus souvent rapportée. Si la MANOVA est significative, on cherche ensuite quelles variables diffèrent, par des ANOVA univariées avec un seuil corrigé, ou par une analyse discriminante.',
            'when_to_use' => [
                'Vous comparez plusieurs groupes sur plusieurs variables quantitatives liées entre elles (mesures d’un même objet, scores d’un questionnaire).',
                'Vous voulez un test global avant de multiplier les comparaisons variable par variable.',
                'Vous soupçonnez que les groupes diffèrent par une combinaison de variables plutôt que par une seule.',
            ],
            'when_to_avoid' => [
                'Les matrices de covariance sont très différentes d’un groupe à l’autre (test M de Box très significatif) et les effectifs sont déséquilibrés.',
                'Les résidus sont loin d’une loi normale multivariée, avec des valeurs aberrantes multivariées marquées, et les effectifs sont petits.',
                'Le nombre de variables approche l’effectif du plus petit groupe : les matrices deviennent instables.',
            ],
            'result_reading' => 'Le tableau des moyennes par espèce montre d’abord ce qui est comparé : setosa a des pétales beaucoup plus petits que les deux autres espèces. Dans la sortie de la MANOVA, ignorez la ligne Intercept (statsmodels) : seul le facteur espece compte. Pour chacune des quatre statistiques, lisez la valeur, les degrés de liberté, le F approché et la p-valeur. Avec 4 variables, 3 espèces et 150 fleurs, la trace de Pillai doit avoir 8 et 290 degrés de liberté ; elle varie entre 0 et 2 (le plus petit des nombres de variables et de contrastes). On s’attend ici à une p-valeur extrêmement petite, affichée comme 0.0000 ou < 2.2e-16. Les ANOVA de suivi indiquent quelles mesures diffèrent : comparez chaque p-valeur au seuil de Bonferroni 0,0125. L’eta carré partiel, égal à la trace de Pillai divisée par 2 ici, mesure la taille de l’effet (de 0 à 1). Enfin, comparez les écarts-types par espèce (Python) ou lisez le test M de Box (R) : un test de Box significatif est fréquent sur de grands effectifs et invite à privilégier la trace de Pillai.',
            'report_sentence' => 'Une MANOVA à un facteur montre que les quatre mesures florales, considérées ensemble, diffèrent selon l’espèce (trace de Pillai = [V], F([ddl1], [ddl2]) = [F], p [p], eta² partiel = [eta²]). Les ANOVA de suivi, au seuil corrigé de Bonferroni (α = 0,0125), indiquent des différences significatives pour [liste des mesures] (par exemple longueur du pétale : F(2, 147) = [F], p [p]).',
            'common_errors' => [
                'Enchaîner quatre ANOVA sans test global ni correction, ce qui gonfle le risque de conclure à tort.',
                'Rapporter le lambda de Wilks sans vérifier l’homogénéité des covariances, alors que la trace de Pillai est plus robuste.',
                'Lire la ligne Intercept de statsmodels comme le résultat du test.',
                'Conclure sur la seule p-valeur sans taille d’effet ni description des moyennes.',
                'Ajouter des variables quasi redondantes (très corrélées), qui rendent la matrice intra-groupes presque singulière.',
            ],
            'program_part' => $partieTests,
            'visualization' => 'hypothesis-test',
            'taxonomies' => ['domaine-statistique', 'objectif-comparer-groupes', 'etape-evaluer', 'etape-interpreter', 'outil-statsmodels', 'outil-pandas', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-statsmodels',
                    'language' => 'python',
                    'libraries' => ['pandas', 'statsmodels'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'statsmodels 0.14'],
                    'executed' => false,
                    'code' => <<<'PY'
import pandas as pd
import statsmodels.formula.api as smf
from statsmodels.multivariate.manova import MANOVA
from statsmodels.stats.anova import anova_lm

iris = pd.read_csv("iris.csv")
mesures = ["longueur_sepale", "largeur_sepale", "longueur_petale", "largeur_petale"]

# Moyennes par espèce : ce que la MANOVA va comparer conjointement.
print(iris.groupby("espece")[mesures].mean().round(2))

# MANOVA à un facteur : les quatre mesures à gauche, le facteur à droite.
manova = MANOVA.from_formula(" + ".join(mesures) + " ~ espece", data=iris)
resultat = manova.mv_test()
print(resultat)

# Tableau du seul facteur espece (la ligne Intercept ne nous intéresse pas).
tableau = resultat.results["espece"]["stat"]
print(tableau)
pillai = tableau.loc["Pillai's trace", "Value"]
print("Eta carré partiel :", round(pillai / 2, 3))  # Pillai / min(4 mesures, 2 contrastes).

# Suivi : une ANOVA par mesure, seuil corrigé de Bonferroni (0,05 / 4).
seuil = 0.05 / len(mesures)
for mesure in mesures:
    anova = anova_lm(smf.ols(f"{mesure} ~ espece", data=iris).fit())
    f_val, p_val = anova.loc["espece", "F"], anova.loc["espece", "PR(>F)"]
    print(f"{mesure} : F = {f_val:.1f}, p = {p_val:.2e}, significatif : {p_val < seuil}")

# Hypothèse à examiner : dispersion comparable des groupes (écarts-types par espèce).
print(iris.groupby("espece")[mesures].std().round(2))
PY,
                    'explanations' => [
                        ['title' => 'Importer et charger', 'explanation' => 'MANOVA fait le test multivarié ; ols et anova_lm serviront aux ANOVA de suivi. La liste mesures évite de réécrire les quatre noms.', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Décrire avant de tester', 'explanation' => 'Le tableau des moyennes par espèce montre l’ampleur et le sens des différences, que le test seul ne donne pas.', 'line_start' => 9, 'line_end' => 10],
                        ['title' => 'Lancer la MANOVA', 'explanation' => 'La formule « mesure1 + mesure2 + ... ~ espece » est construite avec join. mv_test calcule les quatre statistiques multivariées pour chaque terme du modèle.', 'line_start' => 12, 'line_end' => 15],
                        ['title' => 'Extraire le facteur et la taille d’effet', 'explanation' => 'results["espece"]["stat"] est un tableau (lignes : Wilks, Pillai, Hotelling-Lawley, Roy ; colonnes : Value, Num DF, Den DF, F Value, Pr > F). L’eta carré partiel vaut la trace de Pillai divisée par s, le plus petit entre le nombre de variables (4) et le nombre de groupes moins un (2).', 'line_start' => 17, 'line_end' => 21],
                        ['title' => 'ANOVA de suivi', 'explanation' => 'Pour chaque mesure, une ANOVA à un facteur ; on compare sa p-valeur au seuil de Bonferroni 0,05 / 4 pour garder un risque global de 5 %.', 'line_start' => 23, 'line_end' => 28],
                        ['title' => 'Regarder la dispersion', 'explanation' => 'statsmodels ne propose pas le test M de Box ; comparer les écarts-types par groupe donne une première idée de l’homogénéité des dispersions.', 'line_start' => 30, 'line_end' => 31],
                    ],
                    'parameters' => [
                        ['name' => 'formule', 'role' => 'Variables réponses (à gauche, séparées par +) et facteur (à droite).', 'effect_if_increased' => 'Ajouter des réponses redondantes affaiblit le test et peut rendre le calcul instable.', 'starting_value' => '4 mesures ~ espece'],
                        ['name' => 'seuil', 'role' => 'Seuil corrigé de Bonferroni pour les ANOVA de suivi.', 'effect_if_increased' => 'Un seuil plus grand augmente le risque de faux positifs.', 'starting_value' => '0.05 / nombre de variables'],
                        ['name' => 'Pillai\'s trace', 'role' => 'Statistique multivariée retenue.', 'effect_if_increased' => 'Plus elle est proche de son maximum (ici 2), plus les groupes sont séparés.', 'starting_value' => 'Pillai par défaut, Wilks en complément'],
                    ],
                ],
                [
                    'slug' => 'r-manova',
                    'language' => 'r',
                    'libraries' => ['heplots'],
                    'target_versions' => ['R 4.4', 'heplots 1.7'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(heplots))

iris_df <- read.csv("iris.csv")
iris_df$espece <- factor(iris_df$espece)
mesures <- c("longueur_sepale", "largeur_sepale", "longueur_petale", "largeur_petale")

# Moyennes par espèce : ce que la MANOVA va comparer conjointement.
print(sapply(iris_df[mesures], function(v) round(tapply(v, iris_df$espece, mean), 2)))

# MANOVA à un facteur : cbind() réunit les quatre mesures en une réponse multiple.
modele <- manova(cbind(longueur_sepale, largeur_sepale, longueur_petale, largeur_petale) ~ espece,
                 data = iris_df)
print(summary(modele, test = "Pillai"))
print(summary(modele, test = "Wilks"))

# Taille d'effet : eta carré partiel = Pillai / min(4 mesures, 2 contrastes).
pillai <- summary(modele, test = "Pillai")$stats["espece", "Pillai"]
cat("Eta carré partiel :", round(pillai / 2, 3), "\n")

# Suivi : une ANOVA par mesure, à lire au seuil de Bonferroni 0,05 / 4 = 0,0125.
print(summary.aov(modele))

# Hypothèse d'homogénéité des matrices de covariance : test M de Box.
print(boxM(iris_df[mesures], iris_df$espece))
RCODE,
                    'explanations' => [
                        ['title' => 'Préparer les données', 'explanation' => 'heplots fournit le test M de Box. L’espèce est convertie en facteur pour être traitée comme un groupe.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Décrire avant de tester', 'explanation' => 'tapply calcule la moyenne de chaque mesure par espèce ; sapply assemble le tout en un tableau espèces × mesures.', 'line_start' => 7, 'line_end' => 8],
                        ['title' => 'Lancer la MANOVA', 'explanation' => 'cbind() regroupe les quatre colonnes en une réponse multiple. summary affiche la statistique choisie avec son F approché, ses degrés de liberté (num Df, den Df) et sa p-valeur.', 'line_start' => 10, 'line_end' => 14],
                        ['title' => 'Taille d’effet', 'explanation' => 'Le tableau stats du résumé contient la trace de Pillai ; divisée par s = 2, elle donne l’eta carré partiel multivarié.', 'line_start' => 16, 'line_end' => 18],
                        ['title' => 'ANOVA de suivi', 'explanation' => 'summary.aov donne une ANOVA par variable réponse, à lire avec le seuil corrigé de Bonferroni.', 'line_start' => 20, 'line_end' => 21],
                        ['title' => 'Vérifier une hypothèse', 'explanation' => 'boxM teste l’égalité des matrices de covariance entre espèces. Ce test est très sensible sur de grands effectifs : s’il est significatif, préférez la trace de Pillai, plus robuste.', 'line_start' => 23, 'line_end' => 24],
                    ],
                    'parameters' => [
                        ['name' => 'test', 'role' => 'Statistique multivariée affichée par summary.', 'effect_if_increased' => '"Pillai" (par défaut), "Wilks", "Hotelling-Lawley" ou "Roy" ; Roy est la plus puissante mais la moins robuste.', 'starting_value' => '"Pillai"'],
                        ['name' => 'cbind(...)', 'role' => 'Variables réponses analysées conjointement.', 'effect_if_increased' => 'Ajouter des réponses redondantes affaiblit le test.', 'starting_value' => 'Les variables liées à la question'],
                        ['name' => 'Seuil de Bonferroni', 'role' => 'Seuil des ANOVA de suivi.', 'effect_if_increased' => 'Sans correction, le risque global de faux positif dépasse 5 %.', 'starting_value' => '0,05 / 4 = 0,0125'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'pourquoi-analyse-multivariee',
            'title' => 'Pourquoi l’analyse multivariée : individus, variables et inertie',
            'level' => 'debutant',
            'summary' => 'Comprendre le tableau individus × variables, le nuage de points en plusieurs dimensions et la notion d’inertie, base de l’ACP et de la classification.',
            'principle' => 'Un jeu de données se présente comme un tableau : une ligne par individu (un athlète), une colonne par variable (une épreuve). Avec deux variables, on dessine un nuage de points sur une feuille. Avec dix variables, chaque individu est un point dans un espace à dix dimensions, que l’on ne peut plus dessiner : c’est la raison d’être de l’analyse multivariée. Le centre de gravité de ce nuage est l’individu moyen. L’inertie mesure la dispersion du nuage : c’est la moyenne des distances au carré entre chaque individu et le centre, et elle est égale à la somme des variances des variables. Si les variables ont des unités différentes, celle qui a la plus grande variance écrase les autres ; on centre et on réduit alors chaque variable, et l’inertie totale vaut le nombre de variables. Les méthodes factorielles (ACP) cherchent les directions qui concentrent le plus d’inertie, et les méthodes de classification (CAH, K-means) découpent l’inertie en une part entre groupes et une part à l’intérieur des groupes.',
            'when_to_use' => [
                'Vous avez plus de trois variables quantitatives et voulez une vue d’ensemble de leurs liaisons et des individus.',
                'Vous préparez une ACP ou une classification et voulez comprendre ce que ces méthodes optimisent.',
                'Vous devez décider s’il faut réduire les variables (unités différentes) avant une analyse.',
            ],
            'when_to_avoid' => [
                'Vous avez une seule question sur deux variables : un nuage de points et une corrélation suffisent.',
                'Les variables sont qualitatives : la notion d’inertie existe aussi, mais on passe par l’AFC ou l’ACM.',
                'Le tableau contient des valeurs manquantes non traitées : les distances ne sont pas calculables.',
            ],
            'result_reading' => 'La première sortie confirme la forme du tableau : 41 lignes (athlètes) et 10 colonnes (épreuves). L’inertie brute et la somme des variances doivent afficher exactement la même valeur : c’est la propriété fondamentale de l’inertie. La part de chaque épreuve montre le problème des unités : le 1500 m, mesuré en secondes avec une grande dispersion, doit représenter à lui seul la très grande majorité de l’inertie, alors que le saut en hauteur, en mètres, pèse presque rien. Après centrage-réduction, l’inertie normée doit valoir 10,00, le nombre d’épreuves : chaque épreuve compte pour 1. La liste des contributions donne les athlètes les plus éloignés de l’athlète moyen ; avec 41 athlètes, la contribution moyenne est d’environ 2,4 %, et un athlète bien au-dessus est atypique. Enfin, l’extrait de la matrice de corrélation montre des liaisons fortes (par exemple entre 100 m et saut en longueur, de signe négatif puisqu’un temps faible est une bonne performance) : c’est cette redondance que l’ACP va résumer.',
            'report_sentence' => null,
            'common_errors' => [
                'Calculer des distances sur des variables d’unités différentes sans les réduire, ce qui revient à n’analyser que la variable de plus grande variance.',
                'Confondre inertie et variance d’une seule variable : l’inertie est la somme des variances.',
                'Oublier que les variances de l’analyse des données sont calculées avec n et non n - 1 (les résultats diffèrent légèrement des fonctions par défaut).',
                'Inclure parmi les variables actives un score qui résume déjà les autres (total de points, rang).',
            ],
            'program_part' => $partieMultivariee,
            'visualization' => 'pca',
            'taxonomies' => ['domaine-analyse-multivariee', 'objectif-decrire', 'objectif-reduction-dimension', 'etape-explorer', 'outil-pandas', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-pandas',
                    'language' => 'python',
                    'libraries' => ['pandas'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2'],
                    'executed' => false,
                    'code' => <<<'PY'
import pandas as pd

# Le tableau individus × variables : une ligne par athlète, une colonne par épreuve.
decathlon = pd.read_csv("decathlon.csv", index_col="athlete")
epreuves = ["course_100m", "saut_longueur", "lancer_poids", "saut_hauteur", "course_400m",
            "course_110m_haies", "lancer_disque", "saut_perche", "lancer_javelot", "course_1500m"]
X = decathlon[epreuves]
print(X.shape)
print(X.head(3).round(2))

# Centre de gravité : l'athlète « moyen ».
centre = X.mean()

# Inertie : moyenne des distances au carré entre chaque athlète et le centre.
inertie_brute = ((X - centre) ** 2).sum(axis=1).mean()
variances = X.var(ddof=0)
print("Inertie brute :", round(inertie_brute, 2), "; somme des variances :", round(variances.sum(), 2))
print("Part de chaque épreuve (%) :")
print((100 * variances / variances.sum()).sort_values(ascending=False).round(1))

# Après centrage-réduction, chaque épreuve pèse 1 : l'inertie vaut le nombre d'épreuves.
Z = (X - centre) / X.std(ddof=0)
distances2 = (Z ** 2).sum(axis=1)
print("Inertie normée :", round(distances2.mean(), 2))

# Athlètes qui contribuent le plus à l'inertie (les plus éloignés du centre).
contribution = 100 * distances2 / distances2.sum()
print(contribution.sort_values(ascending=False).head(5).round(1))

# Les liaisons entre variables, que l'analyse multivariée va résumer.
print(X.corr().round(2).iloc[:5, :5])
PY,
                    'explanations' => [
                        ['title' => 'Le tableau individus × variables', 'explanation' => 'index_col="athlete" met le nom de l’athlète en étiquette de ligne. On garde les dix épreuves comme variables ; shape doit donner (41, 10).', 'line_start' => 1, 'line_end' => 9],
                        ['title' => 'Le centre de gravité', 'explanation' => 'La moyenne de chaque colonne donne les coordonnées de l’athlète moyen, centre du nuage.', 'line_start' => 11, 'line_end' => 12],
                        ['title' => 'L’inertie brute', 'explanation' => 'Pour chaque athlète, on additionne les carrés des écarts au centre (distance au carré), puis on fait la moyenne. On la compare à la somme des variances calculées avec n (ddof=0) : les deux sont égales. La part de chaque épreuve montre laquelle domine.', 'line_start' => 14, 'line_end' => 19],
                        ['title' => 'L’inertie après réduction', 'explanation' => 'Diviser chaque écart par l’écart-type donne des variables sans unité, de variance 1 : l’inertie vaut alors le nombre de variables.', 'line_start' => 21, 'line_end' => 24],
                        ['title' => 'Contribution des individus', 'explanation' => 'La contribution d’un athlète est la part de l’inertie totale due à sa distance au centre ; les plus fortes signalent les profils atypiques.', 'line_start' => 26, 'line_end' => 28],
                        ['title' => 'Les liaisons', 'explanation' => 'La matrice de corrélation (extrait 5 × 5) montre que les variables se recoupent : c’est ce qui permet de résumer le nuage par peu d’axes.', 'line_start' => 30, 'line_end' => 31],
                    ],
                    'parameters' => [
                        ['name' => 'ddof', 'role' => 'Diviseur de la variance : n - ddof.', 'effect_if_increased' => 'ddof=1 (défaut de pandas pour std et var) donne des valeurs un peu plus grandes ; l’analyse des données utilise n (ddof=0).', 'starting_value' => '0'],
                        ['name' => 'index_col', 'role' => 'Colonne utilisée comme étiquette des lignes.', 'effect_if_increased' => 'Sans elle, le nom de l’athlète serait une variable texte dans le tableau.', 'starting_value' => '"athlete"'],
                        ['name' => 'head(5)', 'role' => 'Nombre d’athlètes affichés parmi les plus contributifs.', 'effect_if_increased' => 'Affiche plus d’individus, sans changer le calcul.', 'starting_value' => '5'],
                    ],
                ],
                [
                    'slug' => 'r-base',
                    'language' => 'r',
                    'libraries' => ['stats'],
                    'target_versions' => ['R 4.4'],
                    'executed' => false,
                    'code' => <<<'RCODE'
decathlon <- read.csv("decathlon.csv")
rownames(decathlon) <- decathlon$athlete
epreuves <- c("course_100m", "saut_longueur", "lancer_poids", "saut_hauteur", "course_400m",
              "course_110m_haies", "lancer_disque", "saut_perche", "lancer_javelot", "course_1500m")
X <- decathlon[, epreuves]
print(dim(X))
print(round(head(X, 3), 2))

# Centre de gravité : l'athlète « moyen ».
centre <- colMeans(X)
ecarts <- sweep(as.matrix(X), 2, centre)

# Inertie : moyenne des distances au carré entre chaque athlète et le centre.
inertie_brute <- mean(rowSums(ecarts^2))
variances <- colMeans(ecarts^2)  # Variances calculées avec n, pas n - 1.
cat("Inertie brute :", round(inertie_brute, 2), "; somme des variances :", round(sum(variances), 2), "\n")
cat("Part de chaque épreuve (%) :\n")
print(round(sort(100 * variances / sum(variances), decreasing = TRUE), 1))

# Après centrage-réduction, chaque épreuve pèse 1 : l'inertie vaut le nombre d'épreuves.
Z <- sweep(ecarts, 2, sqrt(variances), "/")
distances2 <- rowSums(Z^2)
cat("Inertie normée :", round(mean(distances2), 2), "\n")

# Athlètes qui contribuent le plus à l'inertie (les plus éloignés du centre).
contribution <- 100 * distances2 / sum(distances2)
print(round(head(sort(contribution, decreasing = TRUE), 5), 1))

# Les liaisons entre variables, que l'analyse multivariée va résumer.
print(round(cor(X)[1:5, 1:5], 2))
RCODE,
                    'explanations' => [
                        ['title' => 'Le tableau individus × variables', 'explanation' => 'Les noms des athlètes deviennent les noms de lignes ; on garde les dix épreuves. dim doit donner 41 et 10.', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Le centre de gravité', 'explanation' => 'colMeans donne l’athlète moyen ; sweep soustrait ce centre à chaque ligne pour obtenir les écarts.', 'line_start' => 9, 'line_end' => 11],
                        ['title' => 'L’inertie brute', 'explanation' => 'rowSums(ecarts^2) donne la distance au carré de chaque athlète au centre ; sa moyenne est l’inertie. Elle est égale à la somme des variances calculées avec n. La part de chaque épreuve montre laquelle domine.', 'line_start' => 13, 'line_end' => 18],
                        ['title' => 'L’inertie après réduction', 'explanation' => 'On divise chaque écart par l’écart-type de sa colonne : chaque variable a une variance de 1 et l’inertie vaut 10. On n’utilise pas scale(), qui divise par l’écart-type en n - 1.', 'line_start' => 20, 'line_end' => 23],
                        ['title' => 'Contribution des individus', 'explanation' => 'La part de l’inertie due à chaque athlète ; les cinq plus fortes sont affichées.', 'line_start' => 25, 'line_end' => 27],
                        ['title' => 'Les liaisons', 'explanation' => 'Un extrait 5 × 5 de la matrice de corrélation montre la redondance entre épreuves.', 'line_start' => 29, 'line_end' => 30],
                    ],
                    'parameters' => [
                        ['name' => 'sweep(..., 2, ...)', 'role' => 'Applique une opération colonne par colonne (2 = colonnes).', 'effect_if_increased' => 'Avec 1, l’opération porterait sur les lignes, ce qui n’a pas de sens ici.', 'starting_value' => '2'],
                        ['name' => 'colMeans(ecarts^2)', 'role' => 'Variance avec diviseur n.', 'effect_if_increased' => 'var() divise par n - 1 et donne des valeurs un peu plus grandes.', 'starting_value' => 'Diviseur n'],
                        ['name' => 'head(..., 5)', 'role' => 'Nombre d’athlètes affichés.', 'effect_if_increased' => 'Affiche plus d’individus, sans changer le calcul.', 'starting_value' => '5'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'acp-calcul-matriciel',
            'title' => 'ACP from scratch : matrice de corrélation et diagonalisation',
            'level' => 'intermediaire',
            'summary' => 'Refaire une ACP normée à la main : centrer-réduire, calculer la matrice de corrélation, la diagonaliser, puis en déduire coordonnées, corrélations et contributions.',
            'principle' => 'Une ACP normée n’est rien d’autre que la diagonalisation de la matrice de corrélation. On centre et réduit les données (tableau Z), puis on calcule la matrice de corrélation C = ZᵀZ / n. Ses vecteurs propres donnent les directions des axes, et ses valeurs propres l’inertie portée par chaque axe ; leur somme vaut le nombre de variables. Les coordonnées des individus s’obtiennent en projetant Z sur les vecteurs propres, et la variance de chaque coordonnée est égale à la valeur propre de l’axe. La corrélation d’une variable avec un axe vaut la composante du vecteur propre multipliée par la racine de la valeur propre, et sa contribution est le carré de cette composante. Refaire ce calcul une fois permet de comprendre ce que les fonctions de FactoMineR ou scikit-learn affichent.',
            'when_to_use' => [
                'Vous voulez comprendre d’où viennent les valeurs propres, les coordonnées et les contributions d’une ACP.',
                'Vous devez vérifier ou expliquer les sorties d’un logiciel (différences de signe, de diviseur n ou n - 1).',
                'Vous préparez un cours ou un exercice d’algèbre linéaire appliquée.',
            ],
            'when_to_avoid' => [
                'Vous faites une étude réelle : FactoMineR ou scikit-learn sont plus sûrs et fournissent toutes les aides à l’interprétation.',
                'Le tableau est très grand ou a plus de variables que d’individus : la décomposition en valeurs singulières (SVD) est plus stable.',
                'Les variables sont qualitatives : on passe par l’ACM, pas par une matrice de corrélation.',
            ],
            'result_reading' => 'Les deux contrôles doivent afficher True : la matrice calculée à la main est identique à celle de la fonction de corrélation, et la variance des coordonnées est égale aux valeurs propres. Le tableau des valeurs propres est trié par ordre décroissant ; la somme de toutes les valeurs propres vaut 10 (le nombre d’épreuves), donc une valeur propre supérieure à 1 indique un axe qui résume plus qu’une épreuve seule. Pour le décathlon, on doit retrouver les valeurs de la fiche « Interpréter et rédiger une ACP » : environ un tiers de l’inertie sur l’axe 1 et un peu plus de la moitié sur le plan 1-2. Dans le tableau des épreuves, les contributions d’un axe somment à 100 % ; une contribution supérieure à 10 % (la moyenne) signale une épreuve qui construit l’axe. Le signe des corrélations peut être inversé par rapport à un autre logiciel : un vecteur propre est défini au signe près. En Python, les cos² affichés donnent les athlètes les mieux représentés sur le plan ; en R, le dernier contrôle confirme que prcomp trouve les mêmes axes au signe près.',
            'report_sentence' => null,
            'common_errors' => [
                'Utiliser np.linalg.eig au lieu de eigh pour une matrice symétrique, ce qui peut renvoyer des valeurs dans le désordre ou avec une partie imaginaire nulle.',
                'Oublier de trier les valeurs propres par ordre décroissant (eigh les renvoie par ordre croissant).',
                'Mélanger diviseurs n et n - 1, ce qui décale légèrement valeurs propres et coordonnées par rapport à FactoMineR.',
                'Comparer les signes des axes entre deux logiciels, alors qu’un vecteur propre est défini au signe près.',
            ],
            'program_part' => $partieMultivariee,
            'visualization' => 'pca',
            'taxonomies' => ['domaine-analyse-multivariee', 'domaine-mathematiques', 'objectif-reduction-dimension', 'etape-entrainer', 'etape-interpreter', 'outil-numpy', 'outil-pandas', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-numpy',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas'],
                    'target_versions' => ['Python 3.12', 'NumPy 2.1', 'pandas 2.2'],
                    'executed' => false,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd

decathlon = pd.read_csv("decathlon.csv")
epreuves = ["course_100m", "saut_longueur", "lancer_poids", "saut_hauteur", "course_400m",
            "course_110m_haies", "lancer_disque", "saut_perche", "lancer_javelot", "course_1500m"]
X = decathlon[epreuves].to_numpy()
n, p = X.shape

# 1. Centrer-réduire (écart-type calculé avec n, comme en analyse des données).
Z = (X - X.mean(axis=0)) / X.std(axis=0)

# 2. Matrice de corrélation : produit matriciel des données réduites, divisé par n.
C = Z.T @ Z / n
print("Identique à np.corrcoef :", np.allclose(C, np.corrcoef(X, rowvar=False)))

# 3. Diagonalisation : eigh convient aux matrices symétriques (ordre croissant).
valeurs, vecteurs = np.linalg.eigh(C)
ordre = np.argsort(valeurs)[::-1]
valeurs, vecteurs = valeurs[ordre], vecteurs[:, ordre]
pourcentage = 100 * valeurs / valeurs.sum()
print(pd.DataFrame({"valeur_propre": valeurs, "pourcentage": pourcentage,
                    "cumul": pourcentage.cumsum()}).round(2).head(4))

# 4. Coordonnées des individus : projection sur les vecteurs propres.
coord = Z @ vecteurs
print("Variance des coordonnées = valeurs propres :", np.allclose(coord.var(axis=0), valeurs))

# 5. Corrélations variables-axes et contributions (%) des variables.
correlations = vecteurs[:, :2] * np.sqrt(valeurs[:2])
contributions = 100 * vecteurs[:, :2] ** 2
print(pd.DataFrame(np.hstack([correlations, contributions]), index=epreuves,
                   columns=["cor.1", "cor.2", "ctr.1", "ctr.2"]).round(2))

# 6. Qualité de représentation (cos²) des athlètes sur le plan 1-2.
cos2 = (coord[:, :2] ** 2).sum(axis=1) / (Z ** 2).sum(axis=1)
print(pd.Series(cos2, index=decathlon["athlete"]).sort_values(ascending=False).head(3).round(2))
PY,
                    'explanations' => [
                        ['title' => 'Préparer la matrice des données', 'explanation' => 'to_numpy transforme les dix épreuves en matrice NumPy de 41 lignes et 10 colonnes ; n et p gardent ces dimensions.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Centrer et réduire', 'explanation' => 'On retire la moyenne de chaque colonne et on divise par son écart-type ; X.std utilise n par défaut en NumPy.', 'line_start' => 10, 'line_end' => 11],
                        ['title' => 'Matrice de corrélation', 'explanation' => 'Z.T @ Z / n donne une matrice 10 × 10 dont chaque case est la corrélation entre deux épreuves. allclose vérifie qu’elle coïncide avec np.corrcoef.', 'line_start' => 13, 'line_end' => 15],
                        ['title' => 'Diagonaliser', 'explanation' => 'eigh, prévue pour les matrices symétriques, renvoie des valeurs propres réelles par ordre croissant ; argsort inversé les trie par ordre décroissant, en réordonnant les vecteurs propres (colonnes) de la même façon. On affiche les quatre premiers axes avec leur pourcentage d’inertie.', 'line_start' => 17, 'line_end' => 23],
                        ['title' => 'Coordonnées des individus', 'explanation' => 'Projeter Z sur les vecteurs propres donne les coordonnées ; leur variance (avec n) est égale aux valeurs propres.', 'line_start' => 25, 'line_end' => 27],
                        ['title' => 'Aides à l’interprétation', 'explanation' => 'Corrélation variable-axe : composante du vecteur propre × racine de la valeur propre. Contribution : carré de la composante, en %. Le cos² d’un athlète est la part de sa distance au centre conservée sur le plan 1-2.', 'line_start' => 29, 'line_end' => 37],
                    ],
                    'parameters' => [
                        ['name' => 'np.linalg.eigh', 'role' => 'Diagonalisation d’une matrice symétrique.', 'effect_if_increased' => 'np.linalg.eig fonctionne aussi mais ne garantit ni l’ordre ni des résultats réels.', 'starting_value' => 'eigh'],
                        ['name' => 'rowvar=False', 'role' => 'Indique à np.corrcoef que les variables sont en colonnes.', 'effect_if_increased' => 'Avec la valeur par défaut (True), on obtiendrait une matrice 41 × 41 de corrélations entre athlètes.', 'starting_value' => 'False'],
                        ['name' => '[:, :2]', 'role' => 'Nombre d’axes retenus pour l’interprétation.', 'effect_if_increased' => 'Garder plus d’axes ajoute des colonnes ; les premiers axes ne changent pas.', 'starting_value' => '2'],
                    ],
                ],
                [
                    'slug' => 'r-eigen',
                    'language' => 'r',
                    'libraries' => ['stats'],
                    'target_versions' => ['R 4.4'],
                    'executed' => false,
                    'code' => <<<'RCODE'
decathlon <- read.csv("decathlon.csv")
epreuves <- c("course_100m", "saut_longueur", "lancer_poids", "saut_hauteur", "course_400m",
              "course_110m_haies", "lancer_disque", "saut_perche", "lancer_javelot", "course_1500m")
X <- as.matrix(decathlon[, epreuves])
n <- nrow(X)

# 1. Centrer-réduire (écart-type calculé avec n, comme en analyse des données).
moyennes <- colMeans(X)
ecarts_types <- sqrt(colMeans(sweep(X, 2, moyennes)^2))
Z <- sweep(sweep(X, 2, moyennes), 2, ecarts_types, "/")

# 2. Matrice de corrélation : produit matriciel des données réduites, divisé par n.
C <- crossprod(Z) / n
cat("Identique à cor() :", isTRUE(all.equal(C, cor(X), check.attributes = FALSE)), "\n")

# 3. Diagonalisation : eigen() renvoie les valeurs propres par ordre décroissant.
decomp <- eigen(C, symmetric = TRUE)
valeurs <- decomp$values
vecteurs <- decomp$vectors
pourcentage <- 100 * valeurs / sum(valeurs)
print(round(head(cbind(valeur_propre = valeurs, pourcentage, cumul = cumsum(pourcentage)), 4), 2))

# 4. Coordonnées des individus : projection sur les vecteurs propres.
coord <- Z %*% vecteurs
cat("Variance des coordonnées = valeurs propres :",
    isTRUE(all.equal(colMeans(coord^2), valeurs)), "\n")

# 5. Corrélations variables-axes et contributions (%) des variables.
correlations <- sweep(vecteurs[, 1:2], 2, sqrt(valeurs[1:2]), "*")
contributions <- 100 * vecteurs[, 1:2]^2
tableau <- cbind(correlations, contributions)
dimnames(tableau) <- list(epreuves, c("cor.1", "cor.2", "ctr.1", "ctr.2"))
print(round(tableau, 2))

# 6. Contrôle avec prcomp : mêmes axes, au signe près.
acp <- prcomp(X, scale. = TRUE)
cat("Mêmes vecteurs propres (au signe près) :",
    isTRUE(all.equal(abs(unname(acp$rotation)), abs(vecteurs))), "\n")
RCODE,
                    'explanations' => [
                        ['title' => 'Préparer la matrice des données', 'explanation' => 'as.matrix transforme les dix épreuves en matrice numérique, nécessaire pour le calcul matriciel.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Centrer et réduire', 'explanation' => 'On calcule moyennes et écarts-types avec le diviseur n, puis on retire la moyenne et on divise par l’écart-type avec sweep. scale() utiliserait n - 1.', 'line_start' => 7, 'line_end' => 10],
                        ['title' => 'Matrice de corrélation', 'explanation' => 'crossprod(Z) calcule ZᵀZ ; divisé par n, on obtient la matrice de corrélation, comparée à cor(X) sans tenir compte des noms.', 'line_start' => 12, 'line_end' => 14],
                        ['title' => 'Diagonaliser', 'explanation' => 'eigen avec symmetric = TRUE renvoie des valeurs propres réelles, déjà triées par ordre décroissant, et les vecteurs propres en colonnes.', 'line_start' => 16, 'line_end' => 21],
                        ['title' => 'Coordonnées et aides à l’interprétation', 'explanation' => 'Z %*% vecteurs donne les coordonnées ; la moyenne de leurs carrés (variance avec n) égale les valeurs propres. Corrélations et contributions s’obtiennent comme dans la fiche ACP.', 'line_start' => 23, 'line_end' => 33],
                        ['title' => 'Contrôle avec prcomp', 'explanation' => 'prcomp trouve les mêmes vecteurs propres (rotation), au signe près. Attention : ses variances (sdev^2) sont calculées avec n - 1 et diffèrent donc légèrement des valeurs propres.', 'line_start' => 35, 'line_end' => 38],
                    ],
                    'parameters' => [
                        ['name' => 'symmetric', 'role' => 'Indique à eigen que la matrice est symétrique.', 'effect_if_increased' => 'Avec FALSE, l’algorithme général est plus lent et peut renvoyer des nombres complexes.', 'starting_value' => 'TRUE'],
                        ['name' => 'check.attributes', 'role' => 'Ignore les noms de lignes et de colonnes dans la comparaison.', 'effect_if_increased' => 'TRUE ferait échouer la comparaison pour une simple différence de noms.', 'starting_value' => 'FALSE'],
                        ['name' => 'scale.', 'role' => 'Réduit les variables dans prcomp (ACP normée).', 'effect_if_increased' => 'FALSE ferait une ACP sur les covariances, avec d’autres axes.', 'starting_value' => 'TRUE'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'consolidation-cah-kmeans',
            'title' => 'Consolider une CAH par K-means',
            'level' => 'intermediaire',
            'summary' => 'Combiner CAH et K-means : choisir le nombre de classes avec l’arbre, puis améliorer la partition en lançant K-means depuis les centres de la CAH.',
            'principle' => 'La CAH (classification ascendante hiérarchique) a deux qualités : l’arbre aide à choisir le nombre de classes, et le résultat ne dépend d’aucun tirage au hasard. Mais une fusion faite tôt n’est jamais remise en cause, si bien que la partition obtenue en coupant l’arbre n’est pas toujours la meilleure possible. K-means, lui, améliore une partition en réaffectant chaque individu au centre le plus proche, mais dépend de ses centres de départ. La consolidation combine les deux : on coupe l’arbre en k classes, on calcule les centres de gravité de ces classes, puis on lance K-means à partir de ces centres. L’inertie intra-classes ne peut que diminuer, et seuls quelques individus changent de classe. Sur de très grands jeux, on fait l’inverse : un K-means avec beaucoup de classes résume d’abord les données, puis une CAH regroupe ces centres. C’est ce que fait HCPC dans FactoMineR avec l’option consol.',
            'when_to_use' => [
                'Vous avez choisi le nombre de classes à l’aide d’un dendrogramme et voulez la partition la plus compacte possible.',
                'Vous voulez un K-means reproductible, sans dépendre d’un tirage aléatoire des centres initiaux.',
                'Vous avez trop d’individus pour une CAH directe et voulez d’abord les résumer par un K-means.',
            ],
            'when_to_avoid' => [
                'Les classes attendues ne sont pas sphériques (formes allongées, imbriquées) : ni Ward ni K-means ne les retrouveront, préférez DBSCAN.',
                'Les variables n’ont pas été réduites alors que leurs unités diffèrent.',
                'Vous voulez conserver exactement la hiérarchie de l’arbre : après consolidation, les classes ne sont plus emboîtées.',
            ],
            'result_reading' => 'Les deux lignes d’inertie doivent montrer une inertie intra-classes consolidée inférieure ou égale à celle de la CAH : c’est la garantie de la méthode. Si elles sont égales, la coupure de l’arbre était déjà optimale pour K-means. Le tableau croisé doit être presque diagonal : la plupart des athlètes restent dans leur classe, et quelques-uns seulement (souvent entre zéro et une poignée) sont réaffectés ; leurs noms sont listés. Un tableau très éloigné de la diagonale indiquerait des classes mal séparées, ou une numérotation différente des classes, à vérifier avant de conclure. Le profil moyen de chaque classe, dans les unités d’origine, sert à nommer les classes : par exemple une classe de sprinteurs (temps faibles au 100 m et au 400 m) et une classe de lanceurs (distances élevées au poids et au disque). N’oubliez pas que, pour les courses, un temps faible est une bonne performance.',
            'report_sentence' => null,
            'common_errors' => [
                'Lancer K-means avec des centres aléatoires après la CAH, ce qui perd le bénéfice du choix fait sur l’arbre.',
                'Comparer les numéros de classe entre deux méthodes sans vérifier qu’ils désignent les mêmes groupes.',
                'Oublier de réduire les variables, de sorte que le 1500 m domine les distances.',
                'Choisir le nombre de classes seulement d’après la hauteur du dendrogramme, sans regarder si les classes ont un sens.',
            ],
            'program_part' => $partieMultivariee,
            'visualization' => 'dendrogram',
            'taxonomies' => ['domaine-analyse-multivariee', 'objectif-segmentation', 'etape-entrainer', 'etape-interpreter', 'outil-scipy', 'outil-scikit-learn', 'outil-r-base', 'outil-factominer'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'scipy', 'scikit-learn'],
                    'target_versions' => ['Python 3.12', 'NumPy 2.1', 'pandas 2.2', 'SciPy 1.14', 'scikit-learn 1.5'],
                    'executed' => false,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from scipy.cluster.hierarchy import fcluster, linkage
from sklearn.cluster import KMeans
from sklearn.preprocessing import StandardScaler

decathlon = pd.read_csv("decathlon.csv", index_col="athlete")
epreuves = ["course_100m", "saut_longueur", "lancer_poids", "saut_hauteur", "course_400m",
            "course_110m_haies", "lancer_disque", "saut_perche", "lancer_javelot", "course_1500m"]
X = StandardScaler().fit_transform(decathlon[epreuves])
k = 3

# 1. CAH de Ward, puis coupure de l'arbre en k classes (numérotées de 1 à k).
arbre = linkage(X, method="ward")
classes_cah = fcluster(arbre, t=k, criterion="maxclust")

# 2. Centres de gravité des classes de la CAH.
centres = np.vstack([X[classes_cah == g].mean(axis=0) for g in range(1, k + 1)])

# 3. Consolidation : K-means démarré depuis ces centres (pas de tirage aléatoire).
kmeans = KMeans(n_clusters=k, init=centres, n_init=1, max_iter=100).fit(X)
classes_conso = kmeans.labels_ + 1


# 4. Comparer l'inertie intra-classes avant et après consolidation.
def inertie_intra(X, classes):
    return sum(((X[classes == g] - X[classes == g].mean(axis=0)) ** 2).sum()
               for g in np.unique(classes))


print("Inertie intra CAH :", round(inertie_intra(X, classes_cah), 2))
print("Inertie intra consolidée :", round(inertie_intra(X, classes_conso), 2))
print(pd.crosstab(classes_cah, classes_conso, rownames=["CAH"], colnames=["Consolidée"]))
print("Athlètes réaffectés :", list(decathlon.index[classes_cah != classes_conso]))

# 5. Profil moyen de chaque classe finale, dans les unités d'origine.
print(decathlon[epreuves].groupby(classes_conso).mean().round(2).T)
PY,
                    'explanations' => [
                        ['title' => 'Préparer les données', 'explanation' => 'Les dix épreuves sont centrées et réduites pour que chacune pèse autant dans les distances. k fixe le nombre de classes, choisi au préalable sur le dendrogramme.', 'line_start' => 1, 'line_end' => 11],
                        ['title' => 'CAH et coupure', 'explanation' => 'linkage avec method="ward" construit l’arbre en minimisant à chaque fusion la hausse de l’inertie intra-classes. fcluster avec criterion="maxclust" coupe l’arbre pour obtenir k classes numérotées de 1 à k.', 'line_start' => 13, 'line_end' => 15],
                        ['title' => 'Centres de la CAH', 'explanation' => 'Pour chaque classe, la moyenne des individus donne son centre de gravité ; vstack empile les k centres dans une matrice k × 10.', 'line_start' => 17, 'line_end' => 18],
                        ['title' => 'Consolidation par K-means', 'explanation' => 'init=centres impose les centres de départ et n_init=1 évite de relancer avec d’autres centres : le résultat est déterministe. Les étiquettes sont décalées de 1 pour correspondre à la numérotation de la CAH.', 'line_start' => 20, 'line_end' => 22],
                        ['title' => 'Comparer les deux partitions', 'explanation' => 'La fonction calcule la somme des carrés des écarts aux centres de chaque classe. On compare les deux inerties, on croise les classes et on liste les athlètes qui ont changé de classe.', 'line_start' => 25, 'line_end' => 34],
                        ['title' => 'Décrire les classes', 'explanation' => 'Les moyennes par classe, dans les unités d’origine (secondes, mètres), servent à donner un nom à chaque classe.', 'line_start' => 36, 'line_end' => 37],
                    ],
                    'parameters' => [
                        ['name' => 'k', 'role' => 'Nombre de classes.', 'effect_if_increased' => 'Plus de classes réduisent l’inertie intra-classes mais donnent des groupes plus petits et plus difficiles à nommer.', 'starting_value' => 'Choisi sur le dendrogramme (ici 3)'],
                        ['name' => 'method', 'role' => 'Critère d’agrégation de la CAH.', 'effect_if_increased' => '"ward" est cohérent avec K-means (inertie) ; "single" ou "complete" donnent d’autres formes de classes.', 'starting_value' => '"ward"'],
                        ['name' => 'init', 'role' => 'Centres de départ de K-means.', 'effect_if_increased' => 'Avec "k-means++", le départ serait aléatoire et la correspondance avec la CAH perdue.', 'starting_value' => 'Centres de la CAH'],
                        ['name' => 'n_init', 'role' => 'Nombre de lancements de K-means.', 'effect_if_increased' => 'Inutile au-delà de 1 quand les centres de départ sont fixés.', 'starting_value' => '1'],
                        ['name' => 'max_iter', 'role' => 'Nombre maximal d’itérations de K-means.', 'effect_if_increased' => 'Sans effet si l’algorithme converge avant, ce qui est le cas en partant de la CAH.', 'starting_value' => '100'],
                    ],
                ],
                [
                    'slug' => 'r-stats',
                    'language' => 'r',
                    'libraries' => ['stats'],
                    'target_versions' => ['R 4.4'],
                    'executed' => false,
                    'code' => <<<'RCODE'
decathlon <- read.csv("decathlon.csv")
rownames(decathlon) <- decathlon$athlete
epreuves <- c("course_100m", "saut_longueur", "lancer_poids", "saut_hauteur", "course_400m",
              "course_110m_haies", "lancer_disque", "saut_perche", "lancer_javelot", "course_1500m")
X <- scale(decathlon[, epreuves])
k <- 3

# 1. CAH de Ward sur les distances euclidiennes, puis coupure en k classes.
arbre <- hclust(dist(X), method = "ward.D2")
classes_cah <- cutree(arbre, k = k)

# 2. Centres de gravité des classes de la CAH (une ligne par classe).
centres <- apply(X, 2, function(v) tapply(v, classes_cah, mean))

# 3. Consolidation : K-means démarré depuis ces centres.
consolidation <- kmeans(X, centers = centres, iter.max = 50)
classes_conso <- consolidation$cluster

# 4. Comparer l'inertie intra-classes avant et après consolidation.
inertie_intra <- function(X, classes) {
  sum(sapply(unique(classes), function(g) sum(scale(X[classes == g, , drop = FALSE], scale = FALSE)^2)))
}
cat("Inertie intra CAH :", round(inertie_intra(X, classes_cah), 2), "\n")
cat("Inertie intra consolidée :", round(consolidation$tot.withinss, 2), "\n")
print(table(CAH = classes_cah, Consolidee = classes_conso))
cat("Athlètes réaffectés :", rownames(X)[classes_cah != classes_conso], "\n")

# 5. Profil moyen de chaque classe finale, dans les unités d'origine.
print(round(t(aggregate(decathlon[, epreuves], by = list(classe = classes_conso), FUN = mean)), 2))

# Raccourci FactoMineR : HCPC(PCA(...), nb.clust = 3, consol = TRUE) fait les étapes 1 à 3.
RCODE,
                    'explanations' => [
                        ['title' => 'Préparer les données', 'explanation' => 'scale centre et réduit les dix épreuves ; les noms d’athlètes deviennent les noms de lignes pour lister ensuite les réaffectés.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'CAH et coupure', 'explanation' => 'hclust avec "ward.D2" applique le critère de Ward sur les distances euclidiennes ; cutree coupe l’arbre en k classes.', 'line_start' => 8, 'line_end' => 10],
                        ['title' => 'Centres de la CAH', 'explanation' => 'Pour chaque colonne, tapply calcule la moyenne par classe ; apply assemble une matrice k × 10, une ligne par classe, dans l’ordre des numéros de classe.', 'line_start' => 12, 'line_end' => 13],
                        ['title' => 'Consolidation par K-means', 'explanation' => 'En passant une matrice à centers, kmeans part de ces centres au lieu d’un tirage aléatoire ; la classe 1 de K-means correspond au départ à la classe 1 de la CAH.', 'line_start' => 15, 'line_end' => 17],
                        ['title' => 'Comparer les deux partitions', 'explanation' => 'La fonction somme les carrés des écarts au centre de chaque classe (scale avec scale = FALSE ne fait que centrer). tot.withinss donne la même quantité pour K-means. Le tableau croisé et la liste des noms montrent qui a changé de classe.', 'line_start' => 19, 'line_end' => 26],
                        ['title' => 'Décrire les classes', 'explanation' => 'aggregate calcule les moyennes par classe dans les unités d’origine ; t() les présente une épreuve par ligne. Le commentaire final rappelle que HCPC fait tout cela en une fonction.', 'line_start' => 28, 'line_end' => 31],
                    ],
                    'parameters' => [
                        ['name' => 'k', 'role' => 'Nombre de classes.', 'effect_if_increased' => 'Plus de classes réduisent l’inertie intra-classes mais donnent des groupes plus difficiles à nommer.', 'starting_value' => 'Choisi sur le dendrogramme (ici 3)'],
                        ['name' => 'method', 'role' => 'Critère d’agrégation de hclust.', 'effect_if_increased' => '"ward.D2" correspond au critère de Ward sur des distances non élevées au carré ; "ward.D" attend des distances au carré.', 'starting_value' => '"ward.D2"'],
                        ['name' => 'centers', 'role' => 'Nombre de classes ou matrice des centres de départ.', 'effect_if_increased' => 'Un simple nombre provoquerait un tirage aléatoire des centres.', 'starting_value' => 'Centres de la CAH'],
                        ['name' => 'iter.max', 'role' => 'Nombre maximal d’itérations.', 'effect_if_increased' => 'Sans effet si l’algorithme converge avant.', 'starting_value' => '50'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'analyse-factorielle-confirmatoire-sem',
            'title' => 'Analyse factorielle confirmatoire et équations structurelles',
            'level' => 'avance',
            'summary' => 'Tester un modèle de facteurs latents fixé à l’avance (AFC), juger son ajustement, puis relier les facteurs entre eux (SEM) avec lavaan ou semopy.',
            'principle' => 'L’analyse factorielle exploratoire laisse les données dire quels items vont ensemble. L’analyse factorielle confirmatoire (AFC, en anglais CFA) fait l’inverse : vous fixez à l’avance quels items mesurent quel facteur latent (une variable non observée, comme une aptitude), et le logiciel vérifie si ce modèle reproduit bien les covariances observées. On juge l’ajustement global avec plusieurs indices : le khi-deux (souvent significatif dès que l’effectif est grand), le CFI et le TLI (bons au-dessus de 0,95, acceptables au-dessus de 0,90), le RMSEA (bon sous 0,06, médiocre au-dessus de 0,10) et le SRMR (bon sous 0,08). On lit ensuite les saturations standardisées, qui mesurent le lien entre chaque item et son facteur. Les modèles d’équations structurelles (SEM) ajoutent des relations de régression entre facteurs latents. L’exemple utilise le jeu classique de Holzinger et Swineford : 301 élèves, neuf tests regroupés en trois aptitudes (visuelle, textuelle, vitesse).',
            'when_to_use' => [
                'Vous disposez d’une théorie ou d’un questionnaire validé qui dit quels items mesurent quel concept.',
                'Vous voulez vérifier qu’une échelle mesure bien les dimensions annoncées avant de calculer des scores.',
                'Vous voulez estimer des relations entre concepts en tenant compte de l’erreur de mesure de leurs items.',
            ],
            'when_to_avoid' => [
                'Vous n’avez aucune hypothèse sur la structure : commencez par une analyse factorielle exploratoire.',
                'L’effectif est faible (moins de 200 individus environ pour un modèle de taille moyenne) : les estimations et les indices sont instables.',
                'Les items sont des réponses ordinales à peu de modalités très asymétriques : utilisez un estimateur adapté (WLSMV, items déclarés ordonnés) plutôt que le maximum de vraisemblance.',
            ],
            'result_reading' => 'Commencez par l’ajustement global. Pour trois facteurs et neuf items, le modèle doit avoir 24 degrés de liberté (45 variances et covariances observées moins 21 paramètres estimés). Sur ce jeu, on s’attend à un khi-deux significatif et à des indices seulement moyens : un CFI autour de 0,9 et un RMSEA nettement au-dessus de 0,06 indiquent un ajustement perfectible. Lisez ensuite les saturations standardisées : une valeur supérieure à 0,5 indique un item qui mesure bien son facteur ; un item nettement plus faible que les autres de son facteur est à examiner. Les corrélations entre facteurs (lignes ~~ en R) disent si les aptitudes sont liées. Les indices de modification (R) proposent les relations à ajouter pour améliorer l’ajustement, par exemple un item qui saturerait aussi un autre facteur ; ne les suivez que si elles ont un sens théorique. Le modèle structurel remplace les corrélations entre facteurs par des régressions : ses coefficients standardisés se lisent comme des pentes, et son ajustement est ici identique à celui de l’AFC, puisque le nombre de paramètres reste le même. semopy et lavaan n’utilisent pas exactement la même fonction d’ajustement par défaut : de petites différences entre langages sont normales.',
            'report_sentence' => 'L’analyse factorielle confirmatoire à trois facteurs (visuel, textuel, vitesse ; 9 tests, n = 301), estimée par maximum de vraisemblance, présente un ajustement [acceptable / médiocre] : χ²([ddl]) = [χ²], p [p], CFI = [CFI], TLI = [TLI], RMSEA = [RMSEA] (IC 90 % : [borne basse] à [borne haute]), SRMR = [SRMR]. Les saturations standardisées varient de [min] à [max]. Dans le modèle structurel, la vitesse est prédite par l’aptitude visuelle (β = [β1], p [p1]) et textuelle (β = [β2], p [p2]).',
            'common_errors' => [
                'Juger le modèle sur le seul khi-deux, presque toujours significatif sur de grands échantillons.',
                'Ajouter une à une les relations suggérées par les indices de modification jusqu’à un bon ajustement, ce qui revient à faire de l’exploratoire déguisé.',
                'Présenter les coefficients non standardisés comme des saturations comparables entre items.',
                'Confirmer le modèle sur les mêmes données qui ont servi à le construire par une analyse exploratoire.',
                'Interpréter les flèches d’un modèle structurel comme des relations causales démontrées.',
            ],
            'program_part' => $partieMultivariee,
            'visualization' => null,
            'taxonomies' => ['domaine-analyse-multivariee', 'domaine-methodes-avancees', 'objectif-reduction-dimension', 'objectif-liaison', 'etape-evaluer', 'etape-interpreter', 'outil-semopy', 'outil-lavaan'],
            'variants' => [
                [
                    'slug' => 'python-semopy',
                    'language' => 'python',
                    'libraries' => ['semopy'],
                    'target_versions' => ['Python 3.12', 'semopy 2.3'],
                    'executed' => false,
                    'code' => <<<'PY'
import semopy
from semopy.examples import holzinger39

# Jeu fourni avec semopy : 301 élèves, 9 tests d'aptitude (x1 à x9).
donnees = holzinger39.get_data()
latentes = ["visuel", "textuel", "vitesse"]

# 1. Modèle de mesure : chaque facteur latent (=~) est mesuré par trois tests.
modele_afc = """
visuel =~ x1 + x2 + x3
textuel =~ x4 + x5 + x6
vitesse =~ x7 + x8 + x9
"""
afc = semopy.Model(modele_afc)
afc.fit(donnees)

# 2. Qualité d'ajustement globale (une ligne, transposée pour la lecture).
indices = semopy.calc_stats(afc)
print(indices[["DoF", "chi2", "chi2 p-value", "CFI", "TLI", "RMSEA"]].T.round(3))

# 3. Saturations standardisées : lien entre chaque test et son facteur.
estimations = afc.inspect(std_est=True)
est_saturation = (estimations["op"] != "~~") & (
    estimations["lval"].str.startswith("x") | estimations["rval"].str.startswith("x"))
print(estimations.loc[est_saturation, ["lval", "op", "rval", "Est. Std", "p-value"]])

# 4. Modèle structurel : la vitesse expliquée par les deux autres facteurs.
modele_sem = modele_afc + "vitesse ~ visuel + textuel\n"
sem = semopy.Model(modele_sem)
sem.fit(donnees)
estimations_sem = sem.inspect(std_est=True)
regressions = (estimations_sem["op"] == "~") & estimations_sem["lval"].isin(latentes) \
    & estimations_sem["rval"].isin(latentes)
print(estimations_sem.loc[regressions, ["lval", "rval", "Est. Std", "p-value"]])
print(semopy.calc_stats(sem)[["DoF", "chi2", "CFI", "RMSEA"]].T.round(3))
PY,
                    'explanations' => [
                        ['title' => 'Charger les données', 'explanation' => 'semopy fournit le jeu de Holzinger et Swineford : neuf tests notés x1 à x9. La liste latentes servira à repérer les relations entre facteurs.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Écrire le modèle de mesure', 'explanation' => 'La syntaxe reprend celle de lavaan : « facteur =~ items » déclare qu’un facteur latent est mesuré par ces items. Model lit la description, fit estime les paramètres.', 'line_start' => 8, 'line_end' => 15],
                        ['title' => 'Juger l’ajustement', 'explanation' => 'calc_stats renvoie une ligne d’indices (degrés de liberté, khi-deux, p-valeur, CFI, TLI, RMSEA, et d’autres) ; .T la transpose pour une lecture verticale.', 'line_start' => 17, 'line_end' => 19],
                        ['title' => 'Lire les saturations', 'explanation' => 'inspect(std_est=True) donne tous les paramètres avec une colonne de valeurs standardisées. Le filtre garde les lignes qui relient un item (nom commençant par x) à un facteur, quelle que soit la manière dont semopy les note.', 'line_start' => 21, 'line_end' => 25],
                        ['title' => 'Passer au modèle structurel', 'explanation' => 'On ajoute une ligne de régression entre facteurs (« ~ ») au modèle de mesure, on réestime, puis on garde les régressions dont les deux côtés sont des facteurs latents, avec leurs coefficients standardisés et leur ajustement.', 'line_start' => 27, 'line_end' => 35],
                    ],
                    'parameters' => [
                        ['name' => '=~', 'role' => 'Opérateur de mesure : le facteur à gauche, ses items à droite.', 'effect_if_increased' => 'Ajouter un item à plusieurs facteurs rend le modèle plus souple, mais plus difficile à interpréter.', 'starting_value' => '3 items ou plus par facteur'],
                        ['name' => '~', 'role' => 'Opérateur de régression entre variables latentes ou observées.', 'effect_if_increased' => 'Chaque relation ajoutée consomme un degré de liberté.', 'starting_value' => 'Relations prévues par la théorie'],
                        ['name' => 'std_est', 'role' => 'Ajoute les estimations standardisées à la sortie de inspect.', 'effect_if_increased' => 'Sans elle, seuls les coefficients bruts, dépendants des unités, sont affichés.', 'starting_value' => 'True'],
                    ],
                ],
                [
                    'slug' => 'r-lavaan',
                    'language' => 'r',
                    'libraries' => ['lavaan'],
                    'target_versions' => ['R 4.4', 'lavaan 0.6-19'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(lavaan))

# Jeu intégré à lavaan : 301 élèves, 9 tests d'aptitude (x1 à x9).
donnees <- HolzingerSwineford1939

# 1. Modèle de mesure : chaque facteur latent (=~) est mesuré par trois tests.
modele_afc <- "
  visuel  =~ x1 + x2 + x3
  textuel =~ x4 + x5 + x6
  vitesse =~ x7 + x8 + x9
"
afc <- cfa(modele_afc, data = donnees)

# 2. Qualité d'ajustement globale.
print(round(fitMeasures(afc, c("chisq", "df", "pvalue", "cfi", "tli",
                               "rmsea", "rmsea.ci.lower", "rmsea.ci.upper", "srmr")), 3))

# 3. Saturations standardisées et corrélations entre facteurs.
sol <- standardizedSolution(afc)
print(sol[sol$op == "=~", c("lhs", "rhs", "est.std", "se", "pvalue")])
print(sol[sol$op == "~~" & sol$lhs != sol$rhs, c("lhs", "rhs", "est.std")])

# 4. Indices de modification : quelles relations ajoutées amélioreraient l'ajustement.
print(head(modindices(afc, sort. = TRUE), 5))

# 5. Modèle structurel : la vitesse expliquée par les deux autres facteurs.
modele_sem <- paste(modele_afc, "vitesse ~ visuel + textuel")
sem_ajuste <- sem(modele_sem, data = donnees)
sol_sem <- standardizedSolution(sem_ajuste)
print(sol_sem[sol_sem$op == "~", c("lhs", "rhs", "est.std", "se", "pvalue")])
print(round(fitMeasures(sem_ajuste, c("chisq", "df", "cfi", "rmsea", "srmr")), 3))
RCODE,
                    'explanations' => [
                        ['title' => 'Charger lavaan et les données', 'explanation' => 'HolzingerSwineford1939 est fourni avec lavaan : neuf tests x1 à x9 passés par 301 élèves.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Écrire et estimer le modèle de mesure', 'explanation' => 'Le modèle est une chaîne de texte : « facteur =~ items ». cfa fixe la première saturation de chaque facteur à 1 pour lui donner une échelle, et autorise les facteurs à être corrélés.', 'line_start' => 6, 'line_end' => 12],
                        ['title' => 'Juger l’ajustement', 'explanation' => 'fitMeasures renvoie les indices demandés : khi-deux, degrés de liberté, p-valeur, CFI, TLI, RMSEA avec son intervalle de confiance à 90 %, SRMR.', 'line_start' => 14, 'line_end' => 16],
                        ['title' => 'Lire les saturations', 'explanation' => 'standardizedSolution donne les estimations standardisées ; les lignes « =~ » sont les saturations, les lignes « ~~ » entre deux facteurs différents sont leurs corrélations.', 'line_start' => 18, 'line_end' => 21],
                        ['title' => 'Indices de modification', 'explanation' => 'modindices estime la baisse du khi-deux si l’on ajoutait chaque paramètre absent ; on affiche les cinq plus grands. Ce sont des pistes, à justifier théoriquement.', 'line_start' => 23, 'line_end' => 24],
                        ['title' => 'Modèle structurel', 'explanation' => 'On ajoute la régression « vitesse ~ visuel + textuel » ; sem estime le modèle complet. On lit les coefficients standardisés des régressions et l’ajustement.', 'line_start' => 26, 'line_end' => 31],
                    ],
                    'parameters' => [
                        ['name' => '=~', 'role' => 'Opérateur de mesure : le facteur à gauche, ses items à droite.', 'effect_if_increased' => 'Un item rattaché à plusieurs facteurs rend le modèle plus souple mais moins lisible.', 'starting_value' => '3 items ou plus par facteur'],
                        ['name' => 'fitMeasures(..., c(...))', 'role' => 'Choix des indices d’ajustement affichés.', 'effect_if_increased' => 'Sans liste, fitMeasures renvoie plusieurs dizaines d’indices.', 'starting_value' => 'chisq, df, cfi, tli, rmsea, srmr'],
                        ['name' => 'sort.', 'role' => 'Trie les indices de modification par ordre décroissant.', 'effect_if_increased' => 'FALSE garde l’ordre des paramètres, moins utile.', 'starting_value' => 'TRUE'],
                        ['name' => 'estimator', 'role' => 'Méthode d’estimation (argument de cfa et sem, non modifié ici).', 'effect_if_increased' => '"MLR" donne des erreurs types robustes à la non-normalité ; "WLSMV" convient aux items ordinaux.', 'starting_value' => '"ML" par défaut'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'analyse-canonique-correlations',
            'title' => 'Analyse canonique des corrélations',
            'level' => 'avance',
            'summary' => 'Mesurer le lien entre deux groupes de variables quantitatives en cherchant les combinaisons linéaires de chaque groupe les plus corrélées entre elles.',
            'principle' => 'La corrélation mesure le lien entre deux variables. L’analyse canonique des corrélations (ACC, en anglais CCA) généralise cette idée à deux groupes de variables mesurées sur les mêmes individus : ici les quatre courses du décathlon d’un côté, les sauts et lancers de l’autre. Elle cherche une combinaison linéaire des courses et une combinaison linéaire des sauts et lancers qui soient le plus corrélées possible ; cette corrélation maximale est la première corrélation canonique. Elle cherche ensuite une deuxième paire, non corrélée à la première, et ainsi de suite, jusqu’au nombre de variables du plus petit groupe. Un test de Wilks dit combien de paires sont significatives. Pour interpréter une paire, on regarde les coefficients de structure : la corrélation de chaque variable d’origine avec la variable canonique de son groupe.',
            'when_to_use' => [
                'Vous avez deux blocs de variables sur les mêmes individus (mesures physiques et résultats, questionnaire et comportements) et voulez résumer leur lien.',
                'Vous voulez savoir combien de dimensions indépendantes relient les deux blocs.',
                'Vous préparez une régression multivariée et voulez d’abord une vue globale des liaisons entre blocs.',
            ],
            'when_to_avoid' => [
                'L’effectif est faible par rapport au nombre de variables (moins d’une dizaine d’individus par variable) : les premières corrélations canoniques sont fortement surestimées.',
                'Les variables d’un bloc sont presque colinéaires : les coefficients deviennent instables ; préférez la régression PLS.',
                'Les liaisons ne sont pas linéaires, ou des valeurs aberrantes dominent les corrélations.',
            ],
            'result_reading' => 'Les corrélations canoniques s’affichent par ordre décroissant, entre 0 et 1 ; il y en a quatre ici (le plus petit bloc compte quatre courses). La première est toujours au moins aussi grande que la plus forte corrélation simple entre une course et un saut ou un lancer. Le test de Wilks se lit de haut en bas : la ligne « paires 1 à 4 » teste s’il existe au moins une liaison ; si elle est significative, la ligne « paires 2 à 4 » teste s’il en reste après la première, etc. Avec 41 athlètes, on s’attend à ce que seule la première paire, peut-être la deuxième, soit significative. Les deux méthodes Python doivent donner des valeurs proches pour les premières paires ; un écart notable signale un manque de convergence de l’algorithme itératif de scikit-learn. Pour nommer la première paire, lisez les coefficients de structure les plus forts en valeur absolue : par exemple des temps de sprint qui s’opposent au saut en longueur traduisent une dimension « vitesse ». Le signe global d’une paire est arbitraire, seuls les signes relatifs comptent.',
            'report_sentence' => 'L’analyse canonique entre les quatre courses et les six sauts et lancers (n = 41) met en évidence [une] dimension commune significative : première corrélation canonique r = [r1] (Wilks Λ = [Λ], χ²([ddl]) = [χ²], p [p]) ; les dimensions suivantes ne sont pas significatives (p [p2]). La première paire oppose [variables à forte structure du bloc 1] à [variables du bloc 2], ce qui traduit [interprétation].',
            'common_errors' => [
                'Interpréter les coefficients canoniques bruts (poids) au lieu des coefficients de structure, alors que les poids sont instables quand les variables sont corrélées.',
                'Présenter une forte corrélation canonique sur un petit échantillon sans test ni validation.',
                'Commenter toutes les paires, y compris celles que le test de Wilks ne retient pas.',
                'Comparer les signes des variables canoniques entre deux logiciels, alors qu’ils sont arbitraires.',
            ],
            'program_part' => $partieMultivariee,
            'visualization' => 'correlation',
            'taxonomies' => ['domaine-analyse-multivariee', 'objectif-liaison', 'etape-interpreter', 'outil-scikit-learn', 'outil-statsmodels', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'scikit-learn', 'statsmodels'],
                    'target_versions' => ['Python 3.12', 'NumPy 2.1', 'pandas 2.2', 'scikit-learn 1.5', 'statsmodels 0.14'],
                    'executed' => false,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from sklearn.cross_decomposition import CCA
from sklearn.preprocessing import StandardScaler
from statsmodels.multivariate.cancorr import CanCorr

decathlon = pd.read_csv("decathlon.csv")
courses = ["course_100m", "course_400m", "course_110m_haies", "course_1500m"]
autres = ["saut_longueur", "saut_hauteur", "saut_perche",
          "lancer_poids", "lancer_disque", "lancer_javelot"]
X = StandardScaler().fit_transform(decathlon[courses])
Y = StandardScaler().fit_transform(decathlon[autres])

# 1. Corrélations canoniques et test de Wilks (statsmodels, calcul exact).
cc = CanCorr(Y, X)
print("Corrélations canoniques :", np.round(cc.cancorr, 3))
print(cc.corr_test().summary())

# 2. Variables canoniques avec scikit-learn (algorithme itératif).
cca = CCA(n_components=2, max_iter=1000).fit(X, Y)
U, V = cca.transform(X, Y)
for k in range(2):
    print(f"Paire {k + 1} : r = {np.corrcoef(U[:, k], V[:, k])[0, 1]:.3f}")

# 3. Coefficients de structure : corrélation de chaque épreuve avec les variables canoniques.
structure_x = pd.DataFrame([[np.corrcoef(X[:, j], U[:, k])[0, 1] for k in range(2)]
                            for j in range(len(courses))], index=courses, columns=["U1", "U2"])
structure_y = pd.DataFrame([[np.corrcoef(Y[:, j], V[:, k])[0, 1] for k in range(2)]
                            for j in range(len(autres))], index=autres, columns=["V1", "V2"])
print(structure_x.round(2))
print(structure_y.round(2))
PY,
                    'explanations' => [
                        ['title' => 'Former les deux blocs', 'explanation' => 'Le premier bloc contient les quatre courses, le second les trois sauts et les trois lancers. Chaque variable est centrée et réduite pour que les poids soient comparables.', 'line_start' => 1, 'line_end' => 12],
                        ['title' => 'Corrélations canoniques et test', 'explanation' => 'CanCorr de statsmodels calcule exactement toutes les corrélations canoniques (cancorr). corr_test réalise le test de Wilks, pour toutes les paires puis pour les paires restantes, avec les statistiques de Pillai, Hotelling-Lawley et Roy.', 'line_start' => 14, 'line_end' => 17],
                        ['title' => 'Variables canoniques avec scikit-learn', 'explanation' => 'CCA estime les deux premières paires par un algorithme itératif ; transform renvoie les scores U (courses) et V (sauts et lancers). La corrélation de chaque paire doit être proche de la valeur de statsmodels.', 'line_start' => 19, 'line_end' => 23],
                        ['title' => 'Coefficients de structure', 'explanation' => 'Pour chaque épreuve, on calcule sa corrélation avec les variables canoniques de son bloc. Ce sont ces valeurs, plus stables que les poids, qui servent à nommer chaque paire.', 'line_start' => 25, 'line_end' => 31],
                    ],
                    'parameters' => [
                        ['name' => 'n_components', 'role' => 'Nombre de paires canoniques calculées par scikit-learn.', 'effect_if_increased' => 'Au plus le nombre de variables du plus petit bloc (4) ; les paires supplémentaires sont souvent non significatives.', 'starting_value' => '2'],
                        ['name' => 'max_iter', 'role' => 'Nombre maximal d’itérations de l’algorithme de scikit-learn.', 'effect_if_increased' => 'Plus d’itérations évitent un avertissement de non-convergence, sans changer un résultat déjà convergé.', 'starting_value' => '1000'],
                        ['name' => 'CanCorr(Y, X)', 'role' => 'Analyse canonique exacte de statsmodels (endog, exog).', 'effect_if_increased' => 'L’ordre des blocs ne change pas les corrélations canoniques.', 'starting_value' => 'Les deux blocs réduits'],
                    ],
                ],
                [
                    'slug' => 'r-cancor',
                    'language' => 'r',
                    'libraries' => ['stats'],
                    'target_versions' => ['R 4.4'],
                    'executed' => false,
                    'code' => <<<'RCODE'
decathlon <- read.csv("decathlon.csv")
courses <- scale(decathlon[, c("course_100m", "course_400m", "course_110m_haies", "course_1500m")])
autres <- scale(decathlon[, c("saut_longueur", "saut_hauteur", "saut_perche",
                              "lancer_poids", "lancer_disque", "lancer_javelot")])

# 1. Corrélations canoniques (autant que le plus petit des deux blocs : 4).
cc <- cancor(courses, autres)
print(round(cc$cor, 3))

# 2. Test de Wilks (approximation de Bartlett) : reste-t-il une liaison à partir de la paire j ?
n <- nrow(courses); p <- ncol(courses); q <- ncol(autres)
for (j in seq_along(cc$cor)) {
  lambda <- prod(1 - cc$cor[j:length(cc$cor)]^2)
  khi2 <- -(n - 1 - (p + q + 1) / 2) * log(lambda)
  ddl <- (p - j + 1) * (q - j + 1)
  cat(sprintf("Paires %d à %d : Wilks = %.3f, khi2(%d) = %.2f, p = %.4f\n",
              j, length(cc$cor), lambda, khi2, ddl, pchisq(khi2, ddl, lower.tail = FALSE)))
}

# 3. Variables canoniques : combinaisons linéaires des épreuves de chaque bloc.
U <- courses %*% cc$xcoef[, 1:2]
V <- autres %*% cc$ycoef[, 1:2]
print(round(diag(cor(U, V)), 3))

# 4. Coefficients de structure : corrélation de chaque épreuve avec les variables canoniques.
print(round(cor(courses, U), 2))
print(round(cor(autres, V), 2))
RCODE,
                    'explanations' => [
                        ['title' => 'Former les deux blocs', 'explanation' => 'scale centre et réduit les quatre courses d’un côté, les six sauts et lancers de l’autre.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Corrélations canoniques', 'explanation' => 'cancor renvoie les corrélations canoniques (cor) et les coefficients des combinaisons linéaires de chaque bloc (xcoef, ycoef).', 'line_start' => 6, 'line_end' => 8],
                        ['title' => 'Test de Wilks', 'explanation' => 'R de base ne fournit pas de test : on le calcule. Le lambda de Wilks est le produit des (1 - r²) des paires restantes ; l’approximation de Bartlett le transforme en khi-deux à (p - j + 1)(q - j + 1) degrés de liberté. pchisq donne la p-valeur.', 'line_start' => 10, 'line_end' => 18],
                        ['title' => 'Variables canoniques', 'explanation' => 'Multiplier chaque bloc par ses coefficients donne les scores des deux premières paires ; la diagonale de cor(U, V) redonne les deux premières corrélations canoniques.', 'line_start' => 20, 'line_end' => 23],
                        ['title' => 'Coefficients de structure', 'explanation' => 'La corrélation de chaque épreuve avec les variables canoniques de son bloc sert à nommer chaque paire.', 'line_start' => 25, 'line_end' => 27],
                    ],
                    'parameters' => [
                        ['name' => 'xcenter, ycenter', 'role' => 'Centrage des blocs dans cancor (TRUE par défaut, laissés tels quels).', 'effect_if_increased' => 'FALSE suppose des données déjà centrées.', 'starting_value' => 'TRUE'],
                        ['name' => '[, 1:2]', 'role' => 'Nombre de paires canoniques interprétées.', 'effect_if_increased' => 'Interpréter des paires non significatives revient à commenter du bruit.', 'starting_value' => 'Les paires retenues par le test'],
                        ['name' => 'lower.tail = FALSE', 'role' => 'Donne la probabilité de dépasser le khi-deux observé (p-valeur).', 'effect_if_increased' => 'Avec TRUE, on obtiendrait 1 moins la p-valeur.', 'starting_value' => 'FALSE'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'regression-pls',
            'title' => 'Régression PLS (moindres carrés partiels)',
            'level' => 'intermediaire',
            'summary' => 'Prédire une variable à partir de nombreux prédicteurs corrélés en construisant quelques composantes orientées vers la cible, choisies par validation croisée.',
            'principle' => 'Quand les prédicteurs sont nombreux et fortement corrélés, la régression linéaire classique devient instable : ses coefficients varient beaucoup d’un échantillon à l’autre (multicolinéarité). La régression PLS (partial least squares, moindres carrés partiels) résume d’abord les prédicteurs en quelques composantes, comme une ACP, mais avec une différence essentielle : chaque composante est construite pour être à la fois représentative des prédicteurs et liée à la variable à prédire. On régresse ensuite la cible sur ces composantes. Le nombre de composantes est le seul réglage important : on le choisit par validation croisée, en gardant le modèle le plus simple dont l’erreur de prévision est proche de la meilleure. L’importance des variables se lit avec les VIP (variable importance in projection) : une VIP supérieure à 1 désigne une variable influente. Ici, on prédit le total de points du décathlon à partir des dix épreuves ; comme le total est calculé à partir des performances, c’est un exemple contrôlé où toutes les épreuves doivent compter.',
            'when_to_use' => [
                'Vous avez beaucoup de prédicteurs corrélés, parfois plus que d’individus (spectres, capteurs, questionnaires).',
                'Vous voulez prédire une ou plusieurs variables quantitatives tout en gardant une lecture des composantes.',
                'La régression linéaire multiple donne des coefficients instables ou de signes absurdes à cause de la multicolinéarité.',
            ],
            'when_to_avoid' => [
                'Les prédicteurs sont peu nombreux et peu corrélés : la régression linéaire classique est plus simple et équivalente.',
                'Vous voulez tester l’effet propre de chaque variable avec des p-valeurs : la PLS ne fournit pas d’inférence classique.',
                'La relation est fortement non linéaire : un modèle à base d’arbres sera plus adapté.',
            ],
            'result_reading' => 'Le tableau de validation croisée donne, pour chaque nombre de composantes, l’erreur de prévision (RMSE, en points) et le R² sur les plis de test. L’erreur doit baisser nettement avec la première ou les deux premières composantes, puis se stabiliser ou remonter : le nombre retenu est le premier palier, pas forcément le minimum exact. Comme les points sont calculés à partir des épreuves, le R² en validation croisée doit être très élevé (proche de 1) ; sur des données réelles, un tel score devrait au contraire vous faire chercher une fuite de données. Dans le tableau final, les coefficients réduits donnent le gain de points pour une hausse d’un écart-type de chaque épreuve : ils doivent être négatifs pour les courses (un temps plus long fait perdre des points) et positifs pour les sauts et lancers. Les VIP classent les épreuves ; leur moyenne des carrés vaut 1, donc certaines dépassent 1 et d’autres non. Python et R peuvent retenir un nombre de composantes différent, car le découpage des plis n’est pas le même.',
            'report_sentence' => null,
            'common_errors' => [
                'Choisir le nombre de composantes qui minimise l’erreur sur les données d’apprentissage, ce qui mène au surapprentissage.',
                'Oublier de réduire les prédicteurs, si bien que les variables de grande variance dominent les composantes.',
                'Lire les coefficients bruts comme des importances alors qu’ils dépendent des unités ; utilisez les coefficients réduits ou les VIP.',
                'Évaluer le modèle final sur les mêmes données que celles qui ont servi à le régler, sans jeu de test séparé.',
            ],
            'program_part' => 'Partie 7 : Modèles de régression et économétrie',
            'visualization' => 'linear-regression',
            'taxonomies' => ['domaine-regression', 'domaine-analyse-multivariee', 'objectif-regression', 'objectif-reduction-dimension', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn', 'outil-pls'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.12', 'NumPy 2.1', 'pandas 2.2', 'scikit-learn 1.5'],
                    'executed' => false,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from sklearn.cross_decomposition import PLSRegression
from sklearn.metrics import r2_score, root_mean_squared_error
from sklearn.model_selection import KFold, cross_val_predict

decathlon = pd.read_csv("decathlon.csv")
epreuves = ["course_100m", "saut_longueur", "lancer_poids", "saut_hauteur", "course_400m",
            "course_110m_haies", "lancer_disque", "saut_perche", "lancer_javelot", "course_1500m"]
X, y = decathlon[epreuves], decathlon["points"]

# 1. Choisir le nombre de composantes par validation croisée (5 plis).
cv = KFold(n_splits=5, shuffle=True, random_state=42)
erreurs = {}
for k in range(1, 7):
    prevision = cross_val_predict(PLSRegression(n_components=k, scale=True), X, y, cv=cv).ravel()
    erreurs[k] = root_mean_squared_error(y, prevision)
    print(f"{k} composante(s) : RMSE = {erreurs[k]:.1f}, R2 = {r2_score(y, prevision):.3f}")
k_choisi = min(erreurs, key=erreurs.get)

# 2. Modèle final sur les épreuves réduites (coefficients comparables entre eux).
X_reduit = (X - X.mean()) / X.std()
pls = PLSRegression(n_components=k_choisi, scale=False).fit(X_reduit, y)
coefs = pd.Series(pls.coef_.ravel(), index=epreuves)

# 3. VIP (importance des variables dans la projection) : > 1 = variable influente.
scores_t, poids_w, charges_q = pls.x_scores_, pls.x_weights_, pls.y_loadings_
ss = (charges_q ** 2).ravel() * (scores_t ** 2).sum(axis=0)
poids_norm = poids_w / np.linalg.norm(poids_w, axis=0)
vip = np.sqrt(len(epreuves) * (poids_norm ** 2 @ ss) / ss.sum())
print(f"Nombre de composantes retenu : {k_choisi}")
print(pd.DataFrame({"coef_reduit": coefs, "VIP": vip}).sort_values("VIP", ascending=False).round(2))
PY,
                    'explanations' => [
                        ['title' => 'Préparer les données', 'explanation' => 'Les dix épreuves sont les prédicteurs, le total de points la cible.', 'line_start' => 1, 'line_end' => 10],
                        ['title' => 'Validation croisée du nombre de composantes', 'explanation' => 'KFold découpe les 41 athlètes en 5 plis mélangés avec une graine fixe. Pour 1 à 6 composantes, cross_val_predict prédit chaque athlète avec un modèle qui ne l’a pas vu ; on en tire RMSE et R². On retient le nombre de composantes à l’erreur la plus faible.', 'line_start' => 12, 'line_end' => 19],
                        ['title' => 'Modèle final', 'explanation' => 'On réduit soi-même les épreuves (écart-type en n - 1) et on ajuste avec scale=False : les coefficients s’expriment alors en points par écart-type d’épreuve, quelle que soit la version de scikit-learn.', 'line_start' => 21, 'line_end' => 24],
                        ['title' => 'Calculer les VIP', 'explanation' => 'ss mesure la part de la cible expliquée par chaque composante. Les poids de chaque composante sont normés, puis la VIP d’une épreuve combine ses poids au carré pondérés par ss. On affiche le nombre de composantes et le tableau trié par VIP.', 'line_start' => 26, 'line_end' => 32],
                    ],
                    'parameters' => [
                        ['name' => 'n_components', 'role' => 'Nombre de composantes PLS.', 'effect_if_increased' => 'Plus de composantes ajustent mieux les données d’apprentissage ; au-delà de l’optimum, l’erreur de validation remonte.', 'starting_value' => 'Choisi par validation croisée'],
                        ['name' => 'scale', 'role' => 'Réduction interne des prédicteurs et de la cible.', 'effect_if_increased' => 'False sur des données non réduites laisse les variables de grande variance dominer.', 'starting_value' => 'True, ou False sur données déjà réduites'],
                        ['name' => 'n_splits', 'role' => 'Nombre de plis de la validation croisée.', 'effect_if_increased' => 'Plus de plis donnent des modèles entraînés sur plus de données, mais un calcul plus long.', 'starting_value' => '5'],
                        ['name' => 'range(1, 7)', 'role' => 'Nombres de composantes essayés.', 'effect_if_increased' => 'Au plus le nombre de prédicteurs (10).', 'starting_value' => '1 à 6'],
                    ],
                ],
                [
                    'slug' => 'r-pls',
                    'language' => 'r',
                    'libraries' => ['pls'],
                    'target_versions' => ['R 4.4', 'pls 2.8'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(pls))

decathlon <- read.csv("decathlon.csv")
epreuves <- c("course_100m", "saut_longueur", "lancer_poids", "saut_hauteur", "course_400m",
              "course_110m_haies", "lancer_disque", "saut_perche", "lancer_javelot", "course_1500m")
donnees <- decathlon[, c(epreuves, "points")]

# 1. PLS avec validation croisée en 5 segments, sur des variables réduites.
set.seed(42)
modele <- plsr(points ~ ., data = donnees, ncomp = 6, scale = TRUE,
               validation = "CV", segments = 5)
print(RMSEP(modele, estimate = "CV"))
print(R2(modele, estimate = "CV"))

# 2. Nombre de composantes : le plus petit modèle à moins d'une erreur type du meilleur.
k <- max(1, selectNcomp(modele, method = "onesigma"))
cat("Nombre de composantes retenu :", k, "\n")

# 3. Coefficients pour des épreuves réduites (car scale = TRUE).
coefs <- coef(modele, ncomp = k)[, 1, 1]

# 4. VIP calculés à partir des poids, des scores et des charges de la cible.
poids_w <- modele$loading.weights[, 1:k, drop = FALSE]
scores_t <- modele$scores[, 1:k, drop = FALSE]
ss <- as.vector(modele$Yloadings[1, 1:k])^2 * colSums(scores_t^2)
poids_norm <- sweep(poids_w, 2, sqrt(colSums(poids_w^2)), "/")
vip <- sqrt(length(epreuves) * as.vector(poids_norm^2 %*% ss) / sum(ss))
print(round(data.frame(coef_reduit = coefs, VIP = vip)[order(-vip), ], 2))
RCODE,
                    'explanations' => [
                        ['title' => 'Préparer les données', 'explanation' => 'On garde les dix épreuves et la cible points dans un même tableau, pour utiliser la formule points ~ . (toutes les autres colonnes).', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Ajuster avec validation croisée', 'explanation' => 'plsr ajuste jusqu’à 6 composantes sur des variables réduites (scale = TRUE). validation = "CV" avec segments = 5 calcule l’erreur de prévision en validation croisée ; set.seed rend le découpage reproductible. RMSEP et R2 affichent l’erreur et le R² pour chaque nombre de composantes.', 'line_start' => 8, 'line_end' => 13],
                        ['title' => 'Choisir le nombre de composantes', 'explanation' => 'selectNcomp avec la règle « onesigma » retient le plus petit modèle dont l’erreur est à moins d’une erreur type du meilleur ; max(1, ...) évite de retenir zéro composante.', 'line_start' => 15, 'line_end' => 17],
                        ['title' => 'Coefficients', 'explanation' => 'Avec scale = TRUE, coef renvoie des coefficients qui s’appliquent aux épreuves réduites : ils se comparent directement entre eux.', 'line_start' => 19, 'line_end' => 20],
                        ['title' => 'Calculer les VIP', 'explanation' => 'Le package pls ne fournit pas de VIP : on les calcule à partir des poids (loading.weights), des scores et des charges de la cible (Yloadings), comme en Python, puis on trie le tableau.', 'line_start' => 22, 'line_end' => 28],
                    ],
                    'parameters' => [
                        ['name' => 'ncomp', 'role' => 'Nombre maximal de composantes ajustées.', 'effect_if_increased' => 'Permet d’explorer plus de modèles ; le choix final se fait avec selectNcomp.', 'starting_value' => '6'],
                        ['name' => 'scale', 'role' => 'Réduit les prédicteurs avant l’ajustement.', 'effect_if_increased' => 'FALSE laisse les épreuves de grande variance (1500 m) dominer.', 'starting_value' => 'TRUE'],
                        ['name' => 'segments', 'role' => 'Nombre de segments de la validation croisée.', 'effect_if_increased' => 'Plus de segments donnent des modèles entraînés sur plus de données, mais un calcul plus long.', 'starting_value' => '5 ou 10'],
                        ['name' => 'method', 'role' => 'Règle de choix du nombre de composantes dans selectNcomp.', 'effect_if_increased' => '"randomization" est une alternative ; « onesigma » favorise les modèles simples.', 'starting_value' => '"onesigma"'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'exploration-interactive-factorielle',
            'title' => 'Explorer une analyse factorielle de façon interactive',
            'level' => 'debutant',
            'summary' => 'Explorer les résultats d’une ACP ou d’une ACM dans le navigateur avec Factoshiny et explor en R, ou avec des graphiques plotly en Python.',
            'principle' => 'Une analyse factorielle produit beaucoup de résultats : plusieurs axes, des dizaines d’individus et de variables, des contributions et des cos². Les graphiques statiques deviennent vite illisibles, avec des étiquettes qui se chevauchent. Les outils interactifs permettent de choisir les axes affichés, de filtrer les points par contribution ou cos², de colorer par une variable qualitative et de lire le nom d’un point au survol. En R, explor ouvre un résultat de FactoMineR dans une application Shiny ; Factoshiny permet en plus de refaire l’analyse à la souris (variables actives ou supplémentaires, nombre d’axes) et affiche le code R correspondant à vos réglages. En Python, on construit soi-même une carte des individus et un cercle des corrélations interactifs avec plotly. Dans tous les cas, l’exploration sert à comprendre ; le résultat final doit être reproduit par un script.',
            'when_to_use' => [
                'Vous découvrez les résultats d’une ACP, d’une AFC ou d’une ACM et voulez repérer rapidement les individus et variables qui structurent les axes.',
                'Vous présentez une analyse à des personnes qui veulent poser leurs propres questions (quel athlète est où, que se passe-t-il sur l’axe 3).',
                'Vous cherchez les bons réglages d’un graphique (axes, filtres, couleurs) avant de l’écrire dans un script.',
            ],
            'when_to_avoid' => [
                'Le résultat doit être reproductible et vérifiable : une suite de clics ne l’est pas, gardez le code.',
                'Le graphique est destiné à un rapport imprimé : produisez une figure statique soignée.',
                'Vous n’avez pas encore compris les notions de contribution et de cos² : l’interface ne remplace pas l’interprétation.',
            ],
            'result_reading' => 'En R, chaque appel ouvre une application dans le navigateur ou le visualiseur de RStudio, et la console reste occupée jusqu’à sa fermeture. Dans explor, l’onglet des valeurs propres donne le pourcentage d’inertie de chaque axe ; les onglets des variables et des individus affichent le cercle des corrélations et la carte des individus, avec des curseurs pour choisir les axes et masquer les points peu contributifs. Survolez un point pour lire son nom, sa coordonnée, sa contribution et son cos². Le bouton qui affiche le code R donne l’instruction qui reproduit le graphique. Dans Factoshiny, vous modifiez l’analyse elle-même (variables supplémentaires, nombre d’axes) et retrouvez le code R correspondant. En Python, les deux fichiers HTML montrent la carte des athlètes colorée par compétition, avec le nom au survol, et le cercle des corrélations : les épreuves proches du cercle sont bien représentées sur le plan. On retrouve les résultats de la fiche ACP : le 100 m et le saut en longueur s’opposent sur l’axe 1, au signe près selon le logiciel.',
            'report_sentence' => null,
            'common_errors' => [
                'Faire toute l’analyse à la souris sans conserver le code, ce qui la rend impossible à reproduire.',
                'Commenter un individu repéré au survol sans regarder son cos².',
                'Lancer explor ou Factoshiny dans un script exécuté avec Rscript : ces fonctions attendent une session interactive.',
                'Oublier de garder un rapport d’aspect de 1 pour le cercle des corrélations, ce qui déforme les angles entre variables.',
            ],
            'program_part' => $partieMultivariee,
            'visualization' => 'pca',
            'taxonomies' => ['domaine-analyse-multivariee', 'domaine-visualisation', 'objectif-reduction-dimension', 'objectif-visualiser', 'etape-interpreter', 'outil-plotly', 'outil-scikit-learn', 'outil-factominer', 'outil-shiny'],
            'variants' => [
                [
                    'slug' => 'python-plotly',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'plotly', 'scikit-learn'],
                    'target_versions' => ['Python 3.12', 'NumPy 2.1', 'pandas 2.2', 'plotly 5.24', 'scikit-learn 1.5'],
                    'executed' => false,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
import plotly.express as px
from sklearn.decomposition import PCA
from sklearn.preprocessing import StandardScaler

decathlon = pd.read_csv("decathlon.csv")
epreuves = ["course_100m", "saut_longueur", "lancer_poids", "saut_hauteur", "course_400m",
            "course_110m_haies", "lancer_disque", "saut_perche", "lancer_javelot", "course_1500m"]
Z = StandardScaler().fit_transform(decathlon[epreuves])
acp = PCA(n_components=2).fit(Z)
coord = acp.transform(Z)
pourcent = 100 * acp.explained_variance_ratio_

# Carte des individus : survol pour le nom, la compétition et les points.
individus = decathlon.assign(axe1=coord[:, 0], axe2=coord[:, 1])
fig = px.scatter(individus, x="axe1", y="axe2", color="competition",
                 hover_name="athlete", hover_data={"points": True, "classement": True},
                 color_discrete_sequence=["#0891b2", "#c2410c"],
                 labels={"axe1": f"Axe 1 ({pourcent[0]:.1f} %)", "axe2": f"Axe 2 ({pourcent[1]:.1f} %)"},
                 title="Carte des athlètes : survolez un point pour l'identifier")
fig.write_html("acp_individus.html", include_plotlyjs="cdn")

# Cercle des corrélations : une flèche par épreuve.
valeurs_propres = acp.explained_variance_ratio_ * len(epreuves)
correlations = acp.components_.T * np.sqrt(valeurs_propres)
cercle = px.scatter(x=correlations[:, 0], y=correlations[:, 1], text=epreuves,
                    range_x=[-1.1, 1.1], range_y=[-1.1, 1.1], title="Cercle des corrélations")
for x, y in correlations:
    cercle.add_shape(type="line", x0=0, y0=0, x1=x, y1=y, line={"color": "#0891b2"})
cercle.add_shape(type="circle", x0=-1, y0=-1, x1=1, y1=1, line={"color": "#64748b"})
cercle.update_traces(textposition="top center")
cercle.update_yaxes(scaleanchor="x", scaleratio=1)
cercle.write_html("acp_cercle.html", include_plotlyjs="cdn")
PY,
                    'explanations' => [
                        ['title' => 'Calculer l’ACP', 'explanation' => 'Les dix épreuves sont centrées et réduites, puis PCA calcule les deux premiers axes ; pourcent garde la part d’inertie de chaque axe pour les titres des axes.', 'line_start' => 1, 'line_end' => 13],
                        ['title' => 'Carte des individus interactive', 'explanation' => 'assign ajoute les coordonnées au tableau d’origine. hover_name met le nom de l’athlète en titre de l’infobulle et hover_data y ajoute les points et le classement ; la couleur distingue les deux compétitions.', 'line_start' => 15, 'line_end' => 22],
                        ['title' => 'Corrélations des épreuves avec les axes', 'explanation' => 'Les valeurs propres de l’ACP normée valent la part d’inertie multipliée par le nombre d’épreuves ; la corrélation d’une épreuve avec un axe est sa composante multipliée par la racine de la valeur propre.', 'line_start' => 24, 'line_end' => 26],
                        ['title' => 'Dessiner le cercle', 'explanation' => 'Chaque épreuve est un point étiqueté relié à l’origine par un segment ; un cercle de rayon 1 sert de repère. scaleanchor impose la même échelle sur les deux axes pour ne pas déformer le cercle.', 'line_start' => 27, 'line_end' => 34],
                    ],
                    'parameters' => [
                        ['name' => 'hover_name', 'role' => 'Colonne affichée en titre de l’infobulle.', 'effect_if_increased' => 'Sans elle, on ne sait pas quel individu se cache derrière un point.', 'starting_value' => '"athlete"'],
                        ['name' => 'n_components', 'role' => 'Nombre d’axes calculés.', 'effect_if_increased' => 'Garder plus d’axes permet d’explorer le plan 1-3 ou 2-3.', 'starting_value' => '2'],
                        ['name' => 'scaleanchor', 'role' => 'Lie l’échelle de l’axe vertical à celle de l’axe horizontal.', 'effect_if_increased' => 'Sans lui, le cercle devient une ellipse et les angles entre épreuves sont faussés.', 'starting_value' => '"x" avec scaleratio=1'],
                    ],
                ],
                [
                    'slug' => 'r-factoshiny-explor',
                    'language' => 'r',
                    'libraries' => ['FactoMineR', 'explor', 'Factoshiny'],
                    'target_versions' => ['R 4.4', 'FactoMineR 2.11', 'explor 0.3.10', 'Factoshiny 2.6'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(FactoMineR))
library(explor)
library(Factoshiny)

data(decathlon, package = "FactoMineR")

# 1. Calculer l'ACP dans un script (reproductible), sans graphique.
acp <- PCA(decathlon, scale.unit = TRUE, quanti.sup = 11:12, quali.sup = 13, graph = FALSE)

# 2. explor : explorer le résultat dans le navigateur (axes, filtres, étiquettes).
# Fermez l'application (onglet ou bouton Stop) pour rendre la main à la console.
explor(acp)

# 3. Factoshiny : refaire l'analyse en cochant les options à la souris ;
# l'application affiche le code R qui correspond à vos réglages.
resultat <- PCAshiny(decathlon)

# 4. Reprendre une analyse déjà calculée pour régler ses graphiques.
resultat_graphiques <- PCAshiny(acp)

# 5. Même démarche pour d'autres méthodes : ACM sur le jeu tea.
data(tea, package = "FactoMineR")
acm <- MCA(tea[, 1:18], graph = FALSE)
explor(acm)

# 6. Une fois les réglages choisis, gardez le code dans le script, par exemple :
plot(acp, choix = "ind", habillage = 13, select = "cos2 0.6", title = "Athlètes bien représentés")
RCODE,
                    'explanations' => [
                        ['title' => 'Charger les packages et les données', 'explanation' => 'FactoMineR calcule les analyses, explor et Factoshiny fournissent les interfaces. decathlon contient les dix épreuves, le rang, les points et la compétition.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Calculer l’ACP par le code', 'explanation' => 'L’analyse est écrite dans le script : rang et points en variables quantitatives supplémentaires, compétition en variable qualitative supplémentaire.', 'line_start' => 7, 'line_end' => 8],
                        ['title' => 'Explorer avec explor', 'explanation' => 'explor ouvre une application Shiny qui reconnaît le résultat de PCA : valeurs propres, cercle des corrélations et carte des individus, avec filtres et infobulles. La console attend la fermeture de l’application.', 'line_start' => 10, 'line_end' => 12],
                        ['title' => 'Refaire l’analyse avec Factoshiny', 'explanation' => 'PCAshiny sur les données permet de choisir à la souris les variables actives et supplémentaires et le nombre d’axes ; sur un résultat existant, il sert à régler les graphiques. Factoshiny(données) choisit automatiquement la méthode adaptée.', 'line_start' => 14, 'line_end' => 19],
                        ['title' => 'Autres méthodes', 'explanation' => 'Les mêmes outils acceptent une ACM : ici sur les 18 premières colonnes (variables actives) du jeu tea.', 'line_start' => 21, 'line_end' => 24],
                        ['title' => 'Revenir au script', 'explanation' => 'Le graphique retenu est réécrit en code : carte des individus colorée par compétition (habillage = 13) et limitée aux athlètes dont le cos² dépasse 0,6.', 'line_start' => 26, 'line_end' => 27],
                    ],
                    'parameters' => [
                        ['name' => 'quanti.sup, quali.sup', 'role' => 'Variables supplémentaires, projetées sans construire les axes.', 'effect_if_increased' => 'Les déclarer actives modifierait les axes.', 'starting_value' => '11:12 et 13'],
                        ['name' => 'habillage', 'role' => 'Variable qualitative qui colore les individus.', 'effect_if_increased' => 'Sans elle, tous les points ont la même couleur.', 'starting_value' => '13 (compétition)'],
                        ['name' => 'select', 'role' => 'Filtre des individus affichés.', 'effect_if_increased' => 'Un seuil de cos² plus élevé n’affiche que les individus très bien représentés.', 'starting_value' => '"cos2 0.6"'],
                        ['name' => 'graph', 'role' => 'Affiche ou non les graphiques par défaut de FactoMineR.', 'effect_if_increased' => 'TRUE ouvre les graphiques statiques en plus.', 'starting_value' => 'FALSE'],
                    ],
                ],
            ],
        ],
    ],
    'links' => [
        ['rapport-eda-automatique', 'premier-contact-dataset', 'precedente'],
        ['rapport-eda-automatique', 'valeurs-manquantes-diagnostic', 'suivante'],
        ['rapport-eda-automatique', 'valeurs-aberrantes', 'suivante'],
        ['graphiques-interactifs', 'choisir-graphique', 'precedente'],
        ['graphiques-interactifs', 'personnaliser-graphiques', 'alternative'],
        ['graphiques-interactifs', 'cartes-geographiques', 'suivante'],
        ['graphiques-interactifs', 'tableau-de-bord-interactif', 'suivante'],
        ['cartes-geographiques', 'graphiques-interactifs', 'precedente'],
        ['cartes-geographiques', 'tableau-de-bord-interactif', 'suivante'],
        ['tableau-de-bord-interactif', 'graphiques-interactifs', 'precedente'],
        ['tableau-de-bord-interactif', 'bonnes-pratiques-graphiques', 'precedente'],
        ['manova', 'anova', 'precedente'],
        ['manova', 'tests-multiples', 'suivante'],
        ['manova', 'analyse-discriminante-lda', 'suivante'],
        ['manova', 'taille-effet', 'alternative'],
        ['pourquoi-analyse-multivariee', 'nuage-points-correlation', 'precedente'],
        ['pourquoi-analyse-multivariee', 'acp', 'suivante'],
        ['pourquoi-analyse-multivariee', 'acp-calcul-matriciel', 'suivante'],
        ['pourquoi-analyse-multivariee', 'cah', 'suivante'],
        ['acp-calcul-matriciel', 'pourquoi-analyse-multivariee', 'precedente'],
        ['acp-calcul-matriciel', 'valeurs-vecteurs-propres', 'precedente'],
        ['acp-calcul-matriciel', 'svd-decomposition', 'alternative'],
        ['acp-calcul-matriciel', 'acp-interpreter-rediger', 'suivante'],
        ['consolidation-cah-kmeans', 'cah', 'precedente'],
        ['consolidation-cah-kmeans', 'k-means', 'precedente'],
        ['consolidation-cah-kmeans', 'hcpc', 'alternative'],
        ['consolidation-cah-kmeans', 'evaluer-clustering', 'suivante'],
        ['analyse-factorielle-confirmatoire-sem', 'analyse-factorielle-exploratoire', 'precedente'],
        ['analyse-factorielle-confirmatoire-sem', 'regression-lineaire-multiple', 'alternative'],
        ['analyse-canonique-correlations', 'correlation', 'precedente'],
        ['analyse-canonique-correlations', 'regression-pls', 'alternative'],
        ['analyse-canonique-correlations', 'afm', 'alternative'],
        ['regression-pls', 'regression-lineaire-multiple', 'precedente'],
        ['regression-pls', 'multicolinearite', 'precedente'],
        ['regression-pls', 'regression-regularisee', 'alternative'],
        ['regression-pls', 'validation-croisee', 'suivante'],
        ['exploration-interactive-factorielle', 'acp', 'precedente'],
        ['exploration-interactive-factorielle', 'acp-interpreter-rediger', 'alternative'],
        ['exploration-interactive-factorielle', 'graphiques-interactifs', 'precedente'],
        ['exploration-interactive-factorielle', 'acm', 'suivante'],
    ],
];
