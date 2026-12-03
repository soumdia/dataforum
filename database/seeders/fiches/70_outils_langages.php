<?php

// Lot 70 : outils de travail et langages (Python, R, Bash), treize fiches au code non exécuté.

$partie1 = 'Partie 1 : Bases mathématiques et outils de travail';
$partie2 = 'Partie 2 : Langages Python, R et SQL';

$fiches = [
    [
        'slug' => 'environnement-travail-python-r',
        'title' => 'Environnement de travail : installer Python, R et RStudio',
        'level' => 'debutant',
        'summary' => 'Installer Python avec conda ou venv, installer R et RStudio, puis gérer les packages et leurs versions pour que vos analyses fonctionnent aussi sur une autre machine.',
        'principle' => 'Un environnement de travail, c’est l’ensemble formé par l’interpréteur (Python ou R), les packages installés et leurs versions. Deux projets peuvent avoir besoin de versions différentes d’une même librairie : si tout est installé au même endroit, mettre à jour pandas pour l’un peut casser l’autre. En Python, on crée donc un environnement isolé par projet, avec conda (distribution Anaconda ou Miniconda, qui gère aussi Python lui-même) ou avec venv (module fourni avec Python) associé à pip. En R, on installe R depuis le site du CRAN, puis RStudio (éditeur gratuit de Posit) qui s’appuie sur ce R ; les packages s’installent avec install.packages et le package renv joue le rôle d’environnement isolé. Dans les deux langages, la règle est la même : installer une fois, charger à chaque session, et noter les versions dans un fichier (environment.yml, requirements.txt ou renv.lock) pour pouvoir recréer l’environnement à l’identique.',
        'when_to_use' => [
            'Au démarrage de chaque nouveau projet, avant d’écrire la première ligne d’analyse.',
            'Quand un script qui fonctionnait hier échoue après une mise à jour de package.',
            'Quand vous partagez un projet avec un collègue, un correcteur ou un serveur de calcul : le fichier de versions lui permet de recréer votre environnement.',
        ],
        'when_to_avoid' => [
            'Pour un essai de cinq minutes dans un notebook en ligne (Google Colab, Posit Cloud) : l’environnement y est déjà prêt.',
            'Quand votre organisation impose une image Docker ou un serveur déjà configuré : suivez sa procédure plutôt que d’installer vos propres versions.',
            'Évitez de mélanger conda et pip dans le même environnement sans nécessité : installez d’abord tout ce qui est disponible avec conda, puis seulement le reste avec pip.',
        ],
        'result_reading' => 'Les premières commandes affichent des numéros de version, par exemple « Python 3.12.x » et « conda 24.x » ; si le terminal répond « command not found » (ou « n’est pas reconnu » sous Windows), le programme n’est pas installé ou pas dans le PATH (liste des dossiers où le système cherche les programmes). Après conda activate, le nom de l’environnement apparaît entre parenthèses au début de l’invite, « (data) », et which python doit pointer vers un dossier qui contient envs/data. La commande python -c doit afficher deux numéros de version sans message d’erreur ; un « ModuleNotFoundError » signifie que le package a été installé dans un autre environnement. Le fichier environment.yml ne liste que les packages que vous avez demandés, alors que requirements.txt liste tous les packages avec leur version exacte (lignes de la forme pandas==2.2.3). En R, sessionInfo() affiche la version de R, le système et la liste des packages attachés avec leur version : c’est ce bloc qu’il faut joindre quand vous demandez de l’aide.',
        'report_sentence' => null,
        'common_errors' => [
            'Installer les packages sans activer l’environnement : ils arrivent dans l’environnement de base et le projet ne les trouve pas.',
            'Avoir plusieurs Python sur la machine (Microsoft Store, python.org, Anaconda) et ne pas savoir lequel est utilisé : vérifiez avec which python (where python sous Windows).',
            'Écrire install.packages dans le script d’analyse : le package est réinstallé à chaque exécution. Installez une fois dans la console, ne gardez que library() dans le script.',
            'Choisir un interpréteur différent dans l’éditeur (VS Code, PyCharm, RStudio) de celui où vous avez installé les packages.',
            'Ne jamais noter les versions : six mois plus tard, personne ne sait avec quelles versions les résultats ont été obtenus.',
        ],
        'program_part' => $partie1,
        'visualization' => null,
        'taxonomies' => ['domaine-langages', 'etape-charger', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'bash-conda',
                'language' => 'bash',
                'libraries' => ['conda', 'venv', 'pip'],
                'executed' => false,
                'target_versions' => ['Miniconda 24.x', 'Python 3.12', 'pip 24.x'],
                'code' => <<<'BASH'
# 1. Vérifier ce qui est déjà installé
python --version
conda --version

# 2. Rendre la commande "conda activate" disponible dans ce script
eval "$(conda shell.bash hook)"

# 3. Créer un environnement isolé nommé "data", avec une version précise de Python
conda create --name data python=3.12 --yes
conda activate data

# 4. Installer les packages depuis le canal conda-forge
conda install --channel conda-forge numpy pandas scikit-learn matplotlib jupyterlab --yes

# 5. Vérifier que le bon Python et les bons packages sont utilisés
which python
python -c "import pandas, sklearn; print(pandas.__version__, sklearn.__version__)"

# 6. Garder une trace des packages demandés pour recréer l'environnement ailleurs
conda env export --from-history > environment.yml
conda deactivate

# Variante sans conda : venv (fourni avec Python) et pip
python -m venv .venv
source .venv/bin/activate      # sous Windows avec Git Bash : source .venv/Scripts/activate
python -m pip install --upgrade pip
python -m pip install numpy pandas scikit-learn matplotlib jupyterlab
python -m pip freeze > requirements.txt
deactivate

# Sur une autre machine : recréer le même environnement
# conda env create --file environment.yml
# python -m pip install -r requirements.txt
BASH,
                'explanations' => [
                    ['title' => 'Vérifier l’existant', 'explanation' => 'Avant d’installer quoi que ce soit, on regarde ce qui est déjà présent. --version affiche le numéro de version du programme. Si conda n’est pas reconnu, installez d’abord Miniconda (version légère d’Anaconda) depuis son site officiel, puis ouvrez un nouveau terminal.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Créer et activer l’environnement', 'explanation' => 'Dans un script, conda activate ne fonctionne qu’après eval "$(conda shell.bash hook)", qui charge les fonctions de conda dans le shell ; dans un terminal déjà initialisé (conda init), cette ligne est inutile. conda create fabrique un dossier séparé contenant son propre Python 3.12 ; --yes évite la question de confirmation. conda activate data fait de cet environnement celui que les commandes suivantes utilisent.', 'line_start' => 5, 'line_end' => 10],
                    ['title' => 'Installer et vérifier les packages', 'explanation' => 'conda install télécharge les packages et leurs dépendances compatibles entre elles. Le canal conda-forge, maintenu par la communauté, propose des versions récentes de presque toutes les librairies scientifiques. which python affiche le chemin du Python utilisé : il doit se trouver dans le dossier de l’environnement. python -c exécute une petite instruction Python pour confirmer que les imports fonctionnent.', 'line_start' => 12, 'line_end' => 17],
                    ['title' => 'Exporter la liste des packages', 'explanation' => 'conda env export écrit la description de l’environnement ; --from-history ne garde que les packages demandés explicitement, ce qui rend le fichier portable entre Windows, macOS et Linux. Le symbole > redirige la sortie vers le fichier environment.yml. conda deactivate revient à l’environnement précédent.', 'line_start' => 19, 'line_end' => 21],
                    ['title' => 'La variante venv et pip', 'explanation' => 'Sans conda, python -m venv .venv crée un environnement dans le dossier caché .venv du projet. Son script d’activation se trouve dans bin sous Linux et macOS, dans Scripts sous Windows ; dans PowerShell, la commande est .venv\Scripts\Activate.ps1. On met pip à jour, on installe les packages, puis pip freeze écrit toutes les versions exactes dans requirements.txt. deactivate quitte l’environnement.', 'line_start' => 23, 'line_end' => 29],
                    ['title' => 'Recréer l’environnement ailleurs', 'explanation' => 'Ces deux commandes, en commentaire, montrent comment un collègue reconstruit le même environnement à partir des fichiers que vous lui transmettez avec le code (par exemple dans le dépôt Git).', 'line_start' => 31, 'line_end' => 33],
                ],
                'parameters' => [
                    ['name' => '--name', 'role' => 'Nom de l’environnement conda à créer.', 'effect_if_increased' => 'Un nom par projet (ou par famille de projets) évite les conflits de versions.', 'starting_value' => 'data, ou le nom du projet'],
                    ['name' => 'python=3.12', 'role' => 'Version de Python installée dans l’environnement.', 'effect_if_increased' => 'Une version très récente peut ne pas encore être prise en charge par certaines librairies.', 'starting_value' => 'L’avant-dernière version stable'],
                    ['name' => '--channel conda-forge', 'role' => 'Dépôt où conda cherche les packages.', 'effect_if_increased' => 'Mélanger plusieurs canaux dans un même environnement provoque parfois des conflits.', 'starting_value' => 'conda-forge'],
                    ['name' => '--from-history', 'role' => 'Limite l’export aux packages demandés explicitement.', 'effect_if_increased' => 'Sans lui, le fichier liste toutes les dépendances avec des numéros propres à votre système et devient difficile à réutiliser ailleurs.', 'starting_value' => 'Activé'],
                ],
            ],
            [
                'slug' => 'r-renv',
                'language' => 'r',
                'libraries' => ['utils', 'renv'],
                'executed' => false,
                'target_versions' => ['R 4.5', 'RStudio 2025.x', 'renv 1.1'],
                'code' => <<<'RCODE'
# À exécuter ligne par ligne dans la console de RStudio
# 1. Vérifier la version de R et le dossier où sont installés les packages
print(R.version.string)
print(.libPaths())

# 2. Installer seulement les packages manquants (une fois par machine)
paquets <- c("readr", "dplyr", "ggplot2", "readxl")
manquants <- paquets[!paquets %in% rownames(installed.packages())]
if (length(manquants) > 0) {
  install.packages(manquants, repos = "https://cloud.r-project.org")
}

# 3. Charger les packages (à chaque nouvelle session)
library(readr)
library(dplyr)
library(ggplot2)

# 4. Vérifier les versions réellement chargées
print(packageVersion("dplyr"))
sessionInfo()

# 5. Figer les versions propres au projet avec renv
install.packages("renv", repos = "https://cloud.r-project.org")
renv::init()        # crée renv.lock et une bibliothèque réservée au projet
renv::snapshot()    # met à jour renv.lock après l'ajout d'un package

# Sur une autre machine, dans le même projet :
# renv::restore()   # réinstalle exactement les versions de renv.lock
RCODE,
                'explanations' => [
                    ['title' => 'Vérifier R', 'explanation' => 'R s’installe depuis le site du CRAN (cran.r-project.org), puis RStudio depuis le site de Posit ; RStudio détecte le R installé. R.version.string affiche la version de R, .libPaths() les dossiers où les packages sont rangés. Sous Windows, si un package refuse de se compiler, installez aussi Rtools.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Installer ce qui manque', 'explanation' => 'installed.packages() renvoie la liste des packages présents ; %in% teste l’appartenance et ! prend la négation. On n’installe donc que les packages absents. repos indique le miroir du CRAN à utiliser, ce qui évite la question posée au premier install.packages.', 'line_start' => 6, 'line_end' => 11],
                    ['title' => 'Charger les packages', 'explanation' => 'Installer met le package sur le disque, une fois pour toutes ; library() le rend utilisable dans la session en cours, et doit être répété à chaque démarrage de R. Au chargement, dplyr signale que certaines de ses fonctions masquent celles de R (filter, lag) : ce message est normal.', 'line_start' => 13, 'line_end' => 16],
                    ['title' => 'Contrôler les versions', 'explanation' => 'packageVersion donne la version d’un package précis. sessionInfo() résume la version de R, le système d’exploitation et tous les packages chargés : c’est l’information à copier dans un rapport ou une question sur un forum.', 'line_start' => 18, 'line_end' => 20],
                    ['title' => 'Isoler le projet avec renv', 'explanation' => 'renv::init() crée dans le projet RStudio une bibliothèque privée et un fichier renv.lock qui note chaque package et sa version. Après l’installation d’un nouveau package, renv::snapshot() met ce fichier à jour. Sur une autre machine, renv::restore() lit renv.lock et réinstalle les mêmes versions. Ces commandes se lancent dans la console, pas dans le script d’analyse.', 'line_start' => 22, 'line_end' => 28],
                ],
                'parameters' => [
                    ['name' => 'repos', 'role' => 'Adresse du dépôt CRAN utilisé pour télécharger les packages.', 'effect_if_increased' => 'Un miroir lointain ou hors service ralentit ou fait échouer l’installation.', 'starting_value' => '"https://cloud.r-project.org"'],
                    ['name' => 'paquets', 'role' => 'Liste des packages dont le projet a besoin.', 'effect_if_increased' => 'Chaque package ajouté allonge l’installation et augmente le risque de conflit : n’ajoutez que ce que vous utilisez.', 'starting_value' => 'Les packages chargés par vos scripts'],
                    ['name' => 'renv::init()', 'role' => 'Active la gestion des versions par projet.', 'effect_if_increased' => 'Sans renv, tous les projets partagent la même bibliothèque et une mise à jour touche tous les projets.', 'starting_value' => 'Une fois, au début du projet'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'notebooks-rapports-reproductibles',
        'title' => 'Notebooks et rapports reproductibles : Jupyter, R Markdown, Quarto',
        'level' => 'debutant',
        'summary' => 'Réunir texte, code, tableaux et graphiques dans un seul document que l’on régénère d’une commande : notebook Jupyter, script Quarto en Python, rapport R Markdown.',
        'principle' => 'Un rapport reproductible est un document dont les chiffres et les graphiques sont produits par le code qu’il contient, au moment où on le compile. On n’y copie-colle aucun résultat : si les données changent, on relance la compilation et tout se met à jour. Jupyter (fichiers .ipynb) découpe le travail en cellules de code et de texte, exécutées une par une dans le navigateur ; c’est pratique pour explorer, mais l’ordre d’exécution peut devenir incohérent. R Markdown (.Rmd) et Quarto (.qmd, ou script .py découpé en cellules) partent d’un fichier texte : un en-tête YAML (bloc de réglages entre deux lignes ---), du texte au format Markdown et des blocs de code. À la compilation, tout le code est exécuté de haut en bas dans une session neuve, puis le résultat est assemblé en HTML, PDF ou Word. Quarto est le successeur de R Markdown : il accepte Python, R et Julia avec la même syntaxe.',
        'when_to_use' => [
            'Pour livrer une analyse à un enseignant, un client ou un collègue, avec le code et les résultats côte à côte.',
            'Pour un rapport périodique (mensuel, hebdomadaire) dont seules les données changent d’une édition à l’autre.',
            'Pour explorer un jeu de données pas à pas dans Jupyter, en gardant une trace des essais.',
        ],
        'when_to_avoid' => [
            'Pour du code réutilisé par plusieurs analyses : placez-le dans des fonctions d’un module ou d’un script, que le notebook importe.',
            'Pour un traitement lourd (plusieurs heures de calcul) : lancez-le en script, enregistrez le résultat, et ne faites que le lire dans le rapport.',
            'Pour une application que l’utilisateur manipule (filtres, choix de période) : un tableau de bord Shiny ou Streamlit convient mieux.',
        ],
        'result_reading' => 'La compilation produit un fichier rapport.html à côté du fichier source. Ouvrez-le dans un navigateur : vous devez y trouver le titre, puis, dans l’ordre, la dimension du tableau (150 lignes et 5 colonnes pour iris), un tableau de trois lignes (une par espèce) avec les moyennes des quatre mesures, le nuage de points des pétales où les trois espèces forment trois groupes distincts, et enfin les versions des logiciels. Dans la version R Markdown, la phrase « Le fichier contient … fleurs » affiche le nombre calculé, pas un chiffre tapé à la main. Si la compilation s’arrête sur une erreur « fichier introuvable », c’est que le document ne s’exécute pas dans le dossier attendu : le chemin des données se lit depuis l’emplacement du fichier .Rmd ou .py. Si un résultat diffère de ce que vous voyiez dans le notebook, c’est souvent qu’une cellule exécutée à la main n’est plus dans le document.',
        'report_sentence' => null,
        'common_errors' => [
            'Exécuter les cellules d’un notebook dans le désordre : le résultat affiché ne correspond plus au code. Avant de livrer, relancez tout depuis le début (Redémarrer et tout exécuter).',
            'Copier un chiffre à la main dans le texte : il ne sera pas mis à jour. Utilisez le code en ligne (`r nrow(...)` en R Markdown) ou une cellule qui affiche la valeur.',
            'Lire un fichier par un chemin absolu propre à votre ordinateur : le rapport ne se compile plus ailleurs.',
            'Versionner un notebook avec ses sorties (images encodées) dans Git : le fichier grossit et les différences deviennent illisibles. Videz les sorties ou utilisez un format texte (.py, .qmd).',
            'Oublier de noter les versions des packages : un rapport reproductible les affiche à la fin.',
        ],
        'program_part' => $partie1,
        'visualization' => null,
        'taxonomies' => ['domaine-langages', 'objectif-decrire', 'etape-interpreter', 'outil-pandas', 'outil-matplotlib', 'outil-dplyr', 'outil-ggplot2'],
        'variants' => [
            [
                'slug' => 'python-quarto-jupyter',
                'language' => 'python',
                'libraries' => ['pandas', 'matplotlib'],
                'executed' => false,
                'target_versions' => ['Python 3.12', 'pandas 2.2', 'matplotlib 3.9', 'Quarto 1.6', 'JupyterLab 4.3'],
                'code' => <<<'PY'
# %% [markdown]
# ---
# title: "Iris : premier rapport reproductible"
# format: html
# jupyter: python3
# ---
#
# Ce rapport lit les données, calcule des moyennes et trace un graphique.
# Pour produire la page HTML : quarto render rapport.py

# %%
import sys

import matplotlib.pyplot as plt
import pandas as pd

iris = pd.read_csv("iris.csv")
iris.shape

# %% [markdown]
# ## Moyennes par espèce

# %%
moyennes = iris.groupby("espece").mean(numeric_only=True).round(2)
moyennes

# %% [markdown]
# ## Longueur et largeur des pétales

# %%
fig, ax = plt.subplots(figsize=(7, 4))
for espece, groupe in iris.groupby("espece"):
    ax.scatter(groupe["longueur_petale"], groupe["largeur_petale"], label=espece)
ax.set_xlabel("Longueur du pétale (cm)")
ax.set_ylabel("Largeur du pétale (cm)")
ax.legend(title="Espèce")
plt.show()

# %% [markdown]
# ## Versions utilisées

# %%
print("Python", sys.version.split()[0], "| pandas", pd.__version__)
PY,
                'explanations' => [
                    ['title' => 'Un script découpé en cellules', 'explanation' => 'Le marqueur # %% ouvre une cellule de code, # %% [markdown] une cellule de texte dont chaque ligne commence par #. Ce format « percent » est reconnu par VS Code, par Jupytext (qui le convertit en notebook .ipynb et inversement) et par Quarto. La première cellule de texte contient l’en-tête YAML : titre, format de sortie (html) et moteur d’exécution (jupyter avec le noyau python3). La commande quarto render rapport.py exécute tout le script et produit rapport.html.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Importer et lire les données', 'explanation' => 'Les imports sont regroupés au début, comme dans tout script. Dans un notebook, la dernière expression d’une cellule est affichée automatiquement : iris.shape, seul sur sa ligne, affiche donc les dimensions sans print.', 'line_start' => 11, 'line_end' => 18],
                    ['title' => 'Un tableau de résultats', 'explanation' => 'groupby("espece") forme un groupe par espèce, mean(numeric_only=True) calcule la moyenne des colonnes numériques et round(2) arrondit. Le titre de section en Markdown (## …) structure la page produite. Le tableau, dernière expression de la cellule, est rendu en tableau HTML.', 'line_start' => 20, 'line_end' => 25],
                    ['title' => 'Un graphique intégré au rapport', 'explanation' => 'plt.subplots crée une figure de 7 sur 4 pouces. La boucle trace un nuage de points par espèce, ce qui donne une couleur et une entrée de légende à chacune. plt.show() affiche la figure dans le notebook ; Quarto l’insère dans la page HTML à cet endroit.', 'line_start' => 27, 'line_end' => 37],
                    ['title' => 'Noter les versions', 'explanation' => 'La dernière cellule affiche la version de Python et de pandas. Quelqu’un qui relit le rapport sait ainsi dans quelles conditions il a été produit. Pour un notebook .ipynb classique, l’équivalent de quarto render est jupyter nbconvert --to html --execute analyse.ipynb.', 'line_start' => 39, 'line_end' => 43],
                ],
                'parameters' => [
                    ['name' => 'format', 'role' => 'Format du document produit par Quarto.', 'effect_if_increased' => 'pdf demande une installation LaTeX (quarto install tinytex) ; docx produit un fichier Word.', 'starting_value' => 'html'],
                    ['name' => 'jupyter', 'role' => 'Noyau (kernel) Jupyter utilisé pour exécuter le code.', 'effect_if_increased' => 'Le nom d’un noyau propre à votre environnement garantit que le rapport utilise les bons packages.', 'starting_value' => 'python3'],
                    ['name' => 'figsize', 'role' => 'Taille de la figure en pouces (largeur, hauteur).', 'effect_if_increased' => 'Une figure plus grande est plus lisible mais occupe plus de place dans la page.', 'starting_value' => '(7, 4)'],
                    ['name' => 'numeric_only', 'role' => 'Restreint la moyenne aux colonnes numériques.', 'effect_if_increased' => 'Sans lui, pandas tente de moyenner la colonne texte et lève une erreur.', 'starting_value' => 'True'],
                ],
            ],
            [
                'slug' => 'r-rmarkdown',
                'language' => 'r',
                'libraries' => ['rmarkdown', 'knitr', 'dplyr', 'ggplot2'],
                'executed' => false,
                'target_versions' => ['R 4.5', 'rmarkdown 2.29', 'knitr 1.49', 'dplyr 1.1', 'ggplot2 3.5'],
                'code' => <<<'RCODE'
---
title: "Iris : premier rapport reproductible"
date: "`r Sys.Date()`"
output: html_document
---

<!-- Pour produire la page HTML : rmarkdown::render("rapport.Rmd") -->

```{r setup, include = FALSE}
knitr::opts_chunk$set(echo = TRUE, message = FALSE, warning = FALSE)
library(dplyr)
library(ggplot2)
```

## Données

```{r lecture}
iris_df <- read.csv("iris.csv")
dim(iris_df)
```

Le fichier contient `r nrow(iris_df)` fleurs et `r ncol(iris_df)` colonnes.

## Moyennes par espèce

```{r moyennes}
iris_df |>
  group_by(espece) |>
  summarise(across(where(is.numeric), mean)) |>
  knitr::kable(digits = 2)
```

## Longueur et largeur des pétales

```{r graphique, fig.width = 7, fig.height = 4}
ggplot(iris_df, aes(longueur_petale, largeur_petale, colour = espece)) +
  geom_point() +
  labs(x = "Longueur du pétale (cm)", y = "Largeur du pétale (cm)", colour = "Espèce")
```

## Versions utilisées

```{r session}
sessionInfo()
```
RCODE,
                'explanations' => [
                    ['title' => 'L’en-tête YAML', 'explanation' => 'Entre les deux lignes ---, l’en-tête règle le document : titre, date calculée au moment de la compilation grâce au code en ligne `r Sys.Date()`, format de sortie html_document. Le commentaire HTML rappelle la commande à lancer dans la console (ou le bouton Knit de RStudio). Pour Quarto, renommez le fichier en .qmd, remplacez output: html_document par format: html et compilez avec quarto render rapport.qmd.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Le bloc de réglages', 'explanation' => 'Un bloc de code (chunk) commence par ```{r nom} et finit par ```. Le bloc setup, avec include = FALSE, s’exécute sans rien afficher. knitr::opts_chunk$set fixe les options de tous les blocs suivants : afficher le code (echo = TRUE) mais pas les messages de chargement ni les avertissements.', 'line_start' => 9, 'line_end' => 13],
                    ['title' => 'Lire les données et citer un chiffre calculé', 'explanation' => 'Le bloc lecture lit le fichier et affiche ses dimensions. La phrase qui suit contient du code en ligne : à la compilation, `r nrow(iris_df)` est remplacé par le nombre de lignes. Le texte reste donc juste si le fichier change.', 'line_start' => 15, 'line_end' => 22],
                    ['title' => 'Un tableau mis en forme', 'explanation' => 'Le pipe natif |> enchaîne les étapes : grouper par espèce, puis calculer la moyenne de toutes les colonnes numériques avec across(where(is.numeric), mean). knitr::kable transforme le résultat en tableau HTML propre, arrondi à deux décimales.', 'line_start' => 24, 'line_end' => 31],
                    ['title' => 'Un graphique dimensionné', 'explanation' => 'Les options fig.width et fig.height du bloc fixent la taille de l’image en pouces. ggplot associe la longueur et la largeur des pétales aux axes et l’espèce à la couleur ; labs écrit les titres d’axes en français.', 'line_start' => 33, 'line_end' => 39],
                    ['title' => 'Les versions en fin de rapport', 'explanation' => 'sessionInfo() affiche la version de R et des packages chargés. Placé à la fin, il documente les conditions exactes de production du rapport.', 'line_start' => 41, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'output', 'role' => 'Format de sortie du document R Markdown.', 'effect_if_increased' => 'pdf_document demande LaTeX (package tinytex) ; word_document produit un fichier .docx.', 'starting_value' => 'html_document'],
                    ['name' => 'include', 'role' => 'Affiche ou non le bloc et ses résultats.', 'effect_if_increased' => 'FALSE exécute le bloc sans rien montrer, utile pour les réglages et les chargements.', 'starting_value' => 'FALSE pour setup, TRUE ailleurs'],
                    ['name' => 'echo', 'role' => 'Montre ou cache le code dans le document final.', 'effect_if_increased' => 'FALSE donne un rapport sans code, plus lisible pour un public non technique.', 'starting_value' => 'TRUE'],
                    ['name' => 'digits', 'role' => 'Nombre de décimales affichées par kable.', 'effect_if_increased' => 'Plus de décimales donnent une fausse impression de précision.', 'starting_value' => '2'],
                    ['name' => 'fig.width / fig.height', 'role' => 'Dimensions de la figure en pouces.', 'effect_if_increased' => 'Une figure plus large laisse plus de place aux étiquettes.', 'starting_value' => '7 et 4'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'git-github-donnees',
        'title' => 'Git et GitHub pour un projet de données',
        'level' => 'debutant',
        'summary' => 'Suivre l’historique de votre code avec Git : commits, branches, fusion, publication sur GitHub, et un fichier .gitignore pour ne pas versionner les données.',
        'principle' => 'Git est un logiciel de gestion de versions : il enregistre des photographies successives (les commits) de votre projet, chacune accompagnée d’un message qui dit ce qui a changé. Vous pouvez revenir à une version antérieure, comparer deux versions et savoir qui a modifié quoi. Une branche est une ligne de travail parallèle : vous y essayez une nouvelle analyse sans toucher à la version principale (main), puis vous la fusionnez (merge) si elle est concluante. GitHub (ou GitLab) héberge une copie du dépôt en ligne, ce qui sert de sauvegarde et permet de travailler à plusieurs. Dans un projet de données, Git suit le code, la configuration et la documentation, mais pas les données : elles sont souvent volumineuses, parfois confidentielles, et Git conserve pour toujours tout ce qui a été commité. Le fichier .gitignore liste ce que Git doit ignorer.',
        'when_to_use' => [
            'Dès le premier script d’un projet, même si vous travaillez seul : l’historique vous sauvera d’une modification malheureuse.',
            'Pour travailler à plusieurs sur le même code sans s’échanger des fichiers par courriel.',
            'Pour rendre un projet à un enseignant ou le montrer à un recruteur, via un dépôt GitHub.',
        ],
        'when_to_avoid' => [
            'Pour stocker des données volumineuses (au-delà de quelques mégaoctets) : utilisez un stockage dédié, Git LFS ou un outil comme DVC qui versionne les données à part.',
            'Pour des données personnelles ou des mots de passe : ils resteraient dans l’historique même après suppression. Ne les commitez jamais, même dans un dépôt privé.',
            'Pour les fichiers produits automatiquement (graphiques, modèles entraînés, sorties de notebook) : on versionne le code qui les produit, pas le résultat.',
        ],
        'result_reading' => 'git init répond « Initialized empty Git repository in … ». Chaque git commit affiche la branche, un identifiant court (sept caractères hexadécimaux) et le nombre de fichiers modifiés. git status est la commande à lancer en cas de doute : après la création de src/analyse.py, il liste ce fichier dans « Untracked files » ; les dossiers de data/ ne doivent jamais y apparaître, sinon le .gitignore est mal écrit. git log --oneline affiche un commit par ligne, du plus récent au plus ancien. La fusion d’une branche qui n’a pas divergé de main se fait en « Fast-forward ». Si git merge annonce « CONFLICT », Git vous demande de choisir entre deux modifications de la même ligne : ouvrez le fichier, gardez la bonne version, puis git add et git commit. Enfin git push affiche la progression de l’envoi, et le dépôt apparaît sur la page GitHub.',
        'report_sentence' => null,
        'common_errors' => [
            'Commiter un fichier de données ou un fichier .env contenant un mot de passe, puis croire qu’un second commit qui le supprime suffit : il reste dans l’historique.',
            'Écrire des messages de commit vides de sens (« modif », « test ») : rédigez une courte phrase qui dit ce que fait le changement.',
            'Faire un seul énorme commit en fin de semaine : des commits petits et fréquents sont plus faciles à comprendre et à annuler.',
            'Travailler directement sur main pour une expérience risquée : créez une branche.',
            'Ajouter une ligne au .gitignore pour un fichier déjà suivi : Git continue de le suivre tant que vous ne lancez pas git rm --cached sur ce fichier.',
        ],
        'program_part' => $partie1,
        'visualization' => null,
        'taxonomies' => ['domaine-langages', 'objectif-industrialiser', 'etape-preparer', 'outil-git'],
        'variants' => [
            [
                'slug' => 'bash-git',
                'language' => 'bash',
                'libraries' => ['git'],
                'executed' => false,
                'target_versions' => ['Git 2.47'],
                'code' => <<<'BASH'
# Configurer Git une fois par machine
git config --global user.name "Prénom Nom"
git config --global user.email "prenom.nom@example.com"
git config --global init.defaultBranch main

# Créer le dépôt et l'arborescence du projet
mkdir projet-ventes && cd projet-ventes
git init
mkdir -p data/raw data/processed src

# Exclure les données et les fichiers générés du suivi
cat > .gitignore << 'EOF'
data/raw/
data/processed/
*.parquet
.venv/
__pycache__/
.ipynb_checkpoints/
.Rproj.user/
.Rhistory
.env
EOF

# Premier commit : le code et la configuration, pas les données
echo "# Projet ventes" > README.md
git add README.md .gitignore
git commit -m "Initialise le projet et ignore les données"

# Nouvelle analyse sur une branche séparée
git switch -c analyse-saisonnalite
echo "import pandas as pd" > src/analyse.py
git status
git add src/analyse.py
git commit -m "Ajoute le script d'analyse de saisonnalité"
git log --oneline

# Revenir sur main et intégrer la branche
git switch main
git merge analyse-saisonnalite
git branch -d analyse-saisonnalite

# Publier sur GitHub (dépôt vide créé au préalable sur le site)
git remote add origin https://github.com/votre-compte/projet-ventes.git
git push -u origin main
BASH,
                'explanations' => [
                    ['title' => 'Se présenter à Git', 'explanation' => 'Chaque commit porte un nom et une adresse : on les règle une fois pour toutes avec --global. init.defaultBranch main nomme la branche principale main, comme sur GitHub.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Créer le dépôt', 'explanation' => 'git init crée le dossier caché .git qui contiendra tout l’historique. On prépare ensuite une arborescence classique : data/raw pour les données brutes jamais modifiées, data/processed pour les données préparées, src pour le code. mkdir -p crée les dossiers intermédiaires sans erreur s’ils existent déjà.', 'line_start' => 6, 'line_end' => 9],
                    ['title' => 'Écrire le .gitignore', 'explanation' => 'cat > .gitignore << \'EOF\' écrit dans le fichier toutes les lignes jusqu’à EOF. Chaque ligne est un motif : un nom suivi de / désigne un dossier, *.parquet tous les fichiers de cette extension. On exclut les données, l’environnement Python (.venv), les caches de Python, de Jupyter et de RStudio, et le fichier .env qui contient souvent des mots de passe. Des modèles prêts à l’emploi existent sur github.com/github/gitignore.', 'line_start' => 11, 'line_end' => 22],
                    ['title' => 'Le premier commit', 'explanation' => 'git add place les fichiers dans la zone de préparation (staging area), c’est-à-dire la liste de ce qui entrera dans le prochain commit. git commit -m enregistre la photographie avec son message.', 'line_start' => 24, 'line_end' => 27],
                    ['title' => 'Travailler sur une branche', 'explanation' => 'git switch -c crée la branche analyse-saisonnalite et s’y place. On crée un fichier, git status montre qu’il n’est pas encore suivi, puis on l’ajoute et on le commite. git log --oneline affiche l’historique résumé, un commit par ligne.', 'line_start' => 29, 'line_end' => 35],
                    ['title' => 'Fusionner la branche', 'explanation' => 'On revient sur main avec git switch main, puis git merge y intègre les commits de la branche. Une fois fusionnée, la branche peut être supprimée avec git branch -d ; Git refuse si elle contient des commits non fusionnés.', 'line_start' => 37, 'line_end' => 40],
                    ['title' => 'Publier sur GitHub', 'explanation' => 'git remote add origin enregistre l’adresse du dépôt distant sous le nom origin. git push -u origin main envoie la branche main et mémorise ce lien : les fois suivantes, git push suffit. GitHub demande une authentification (jeton personnel ou clé SSH), plus un mot de passe.', 'line_start' => 42, 'line_end' => 44],
                ],
                'parameters' => [
                    ['name' => '-m', 'role' => 'Message du commit.', 'effect_if_increased' => 'Un message précis (« Corrige le format des dates ») rend l’historique utile ; un message vague le rend inutile.', 'starting_value' => 'Une phrase au présent'],
                    ['name' => '-c (git switch)', 'role' => 'Crée la branche avant de s’y placer.', 'effect_if_increased' => 'Sans -c, git switch ne fait que changer de branche et échoue si elle n’existe pas.', 'starting_value' => 'Un nom court qui décrit le travail'],
                    ['name' => '-u (git push)', 'role' => 'Associe la branche locale à la branche distante.', 'effect_if_increased' => 'Inutile après le premier envoi.', 'starting_value' => 'Au premier push'],
                    ['name' => '--global', 'role' => 'Applique le réglage à tous les dépôts de l’utilisateur.', 'effect_if_increased' => 'Sans lui, le réglage ne vaut que pour le dépôt courant (utile pour une adresse professionnelle).', 'starting_value' => 'Pour le nom et l’adresse'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'ligne-de-commande',
        'title' => 'Ligne de commande : naviguer, manipuler des fichiers, lancer un script',
        'level' => 'debutant',
        'summary' => 'Se repérer dans les dossiers, copier et renommer des fichiers, inspecter un CSV et lancer un script Python ou R depuis un terminal Bash, avec les équivalents PowerShell.',
        'principle' => 'Un terminal permet de donner des ordres à l’ordinateur en tapant des commandes au lieu de cliquer. C’est indispensable en data science : les serveurs de calcul n’ont pas d’interface graphique, et beaucoup d’outils (conda, git, quarto, Rscript) s’utilisent ainsi. Le terminal travaille toujours dans un dossier courant ; les chemins relatifs (data/iris.csv) partent de ce dossier, les chemins absolus partent de la racine (/home/…, C:/…), et ~ désigne votre dossier personnel. Une commande a la forme nom, options, arguments : ls -l data/. Le symbole | (pipe) envoie la sortie d’une commande à la suivante, > l’écrit dans un fichier. Sous Windows, Git Bash fournit ces commandes Bash ; PowerShell, le terminal natif, a ses propres commandes (Get-Location, Get-ChildItem, Set-Location, Copy-Item, Move-Item, Get-Content, Remove-Item), mais accepte aussi les alias pwd, ls, cd, cp, mv, cat et rm pour les usages simples.',
        'when_to_use' => [
            'Pour lancer un script d’analyse sur un serveur ou de façon automatique (tâche planifiée), sans ouvrir d’éditeur.',
            'Pour jeter un œil à un gros fichier (premières lignes, nombre de lignes) sans le charger dans un tableur qui risque de le tronquer.',
            'Pour utiliser les outils du métier : conda, pip, git, quarto, Rscript.',
        ],
        'when_to_avoid' => [
            'Pour une analyse statistique : les commandes comme cut ou sort ne gèrent pas les guillemets et les séparateurs dans les champs. Passez à Python ou R dès que le fichier n’est pas trivial.',
            'Pour des suppressions massives avec des motifs (rm -r, *) si vous n’êtes pas sûr du dossier courant : vérifiez d’abord avec pwd et ls.',
            'Pour des scripts destinés à Windows et Linux à la fois : un script Python est plus portable qu’un script Bash ou PowerShell.',
        ],
        'result_reading' => 'pwd affiche le chemin du dossier courant, ls -l une ligne par fichier avec ses droits, sa taille et sa date. Après les copies, ls data/ doit afficher iris_brut.csv seul. head -n 5 montre la ligne d’en-tête et quatre lignes de données ; wc -l doit compter 151 lignes pour iris (150 fleurs et l’en-tête). La commande cut … | sort | uniq -c affiche quatre lignes : 50 fois chaque espèce, et 1 fois le mot espece venu de l’en-tête. grep -c "setosa" compte 50 lignes. Le script Python affiche un tableau de trois lignes (une par espèce) et quatre colonnes de moyennes. Le code de retour vaut 0 si le script s’est terminé normalement ; toute autre valeur signale une erreur, dont le message se trouve alors dans journal.txt. « No such file or directory » indique presque toujours que vous n’êtes pas dans le dossier attendu.',
        'report_sentence' => null,
        'common_errors' => [
            'Lancer un script depuis le mauvais dossier : ses chemins relatifs ne trouvent plus les données. Vérifiez avec pwd.',
            'Oublier les guillemets autour d’un chemin qui contient des espaces (« Mes documents ») : la commande voit deux arguments.',
            'Utiliser rm comme une corbeille : la suppression est définitive.',
            'Copier dans PowerShell une commande Bash avec des options propres à Bash (head -n, wc -l) : PowerShell ne les connaît pas. Utilisez Get-Content fichier -TotalCount 5 ou Git Bash.',
            'Confondre > (écrase le fichier) et >> (ajoute à la fin du fichier).',
        ],
        'program_part' => $partie1,
        'visualization' => null,
        'taxonomies' => ['domaine-langages', 'etape-charger', 'outil-pandas'],
        'variants' => [
            [
                'slug' => 'bash-coreutils',
                'language' => 'bash',
                'libraries' => ['coreutils', 'grep', 'python'],
                'executed' => false,
                'target_versions' => ['Bash 5.2 (Git Bash, Linux ou macOS)', 'Python 3.12', 'pandas 2.2'],
                'code' => <<<'BASH'
# Où suis-je ? Que contient ce dossier ?
pwd
ls -l

# Créer l'arborescence d'un projet et s'y déplacer
cd ~
mkdir -p analyse-iris/data analyse-iris/scripts analyse-iris/resultats
cd analyse-iris

# Copier, puis renommer (mv sert aussi à déplacer)
cp ~/Downloads/iris.csv data/
mv data/iris.csv data/iris_brut.csv
ls data/

# Regarder un fichier sans l'ouvrir dans un tableur
head -n 5 data/iris_brut.csv
wc -l data/iris_brut.csv
cut -d "," -f 5 data/iris_brut.csv | sort | uniq -c
grep -c "setosa" data/iris_brut.csv

# Écrire un petit script Python, puis le lancer avec un argument
cat > scripts/resume.py << 'EOF'
import sys
import pandas as pd

donnees = pd.read_csv(sys.argv[1])
print(donnees.groupby("espece").mean().round(2))
EOF
python scripts/resume.py data/iris_brut.csv

# Garder la sortie (et les erreurs) dans un fichier journal
python scripts/resume.py data/iris_brut.csv > resultats/journal.txt 2>&1
echo "Code de retour : $?"
cat resultats/journal.txt

# Lancer un script R de la même façon
# Rscript scripts/resume.R data/iris_brut.csv

# Supprimer avec prudence : rm est définitif, sans corbeille
rm resultats/journal.txt
BASH,
                'explanations' => [
                    ['title' => 'Se repérer', 'explanation' => 'pwd (print working directory) affiche le dossier courant, ls -l son contenu en format long. En PowerShell : Get-Location et Get-ChildItem.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Créer des dossiers et s’y déplacer', 'explanation' => 'cd ~ ramène au dossier personnel. mkdir -p crée plusieurs dossiers d’un coup, y compris les dossiers parents manquants. cd analyse-iris entre dans le projet : les chemins suivants sont relatifs à ce dossier. En PowerShell : Set-Location et New-Item -ItemType Directory.', 'line_start' => 5, 'line_end' => 8],
                    ['title' => 'Copier et renommer', 'explanation' => 'cp source destination copie le fichier téléchargé dans data/. mv renomme le fichier (ou le déplace si la destination est un autre dossier). ls data/ vérifie le résultat. En PowerShell : Copy-Item et Move-Item.', 'line_start' => 10, 'line_end' => 13],
                    ['title' => 'Inspecter un CSV', 'explanation' => 'head -n 5 affiche les cinq premières lignes, wc -l compte les lignes. cut -d "," -f 5 extrait la cinquième colonne (séparateur virgule) ; le pipe | la passe à sort qui trie, puis à uniq -c qui compte les valeurs identiques consécutives. grep -c compte les lignes qui contiennent un motif. En PowerShell : Get-Content data/iris_brut.csv -TotalCount 5 et (Get-Content data/iris_brut.csv).Count.', 'line_start' => 15, 'line_end' => 19],
                    ['title' => 'Écrire et lancer un script', 'explanation' => 'Le bloc cat > … << \'EOF\' écrit un script Python de cinq lignes. sys.argv[1] contient le premier argument donné après le nom du script : le même script peut ainsi traiter n’importe quel fichier. python scripts/resume.py data/iris_brut.csv l’exécute.', 'line_start' => 21, 'line_end' => 29],
                    ['title' => 'Journaliser et vérifier le code de retour', 'explanation' => '> écrit la sortie standard dans le fichier, 2>&1 y ajoute la sortie d’erreur. $? contient le code de retour de la dernière commande : 0 en cas de succès. Un script R se lance de la même façon avec Rscript, et commandArgs(trailingOnly = TRUE) y récupère les arguments.', 'line_start' => 31, 'line_end' => 37],
                    ['title' => 'Supprimer', 'explanation' => 'rm supprime le fichier sans passer par la corbeille ; rm -r supprime un dossier et tout son contenu. En PowerShell : Remove-Item. Vérifiez toujours le dossier courant avant.', 'line_start' => 39, 'line_end' => 40],
                ],
                'parameters' => [
                    ['name' => '-p (mkdir)', 'role' => 'Crée les dossiers parents manquants et ne signale pas d’erreur si le dossier existe.', 'effect_if_increased' => 'Sans -p, mkdir échoue si analyse-iris n’existe pas encore.', 'starting_value' => 'Toujours pour une arborescence'],
                    ['name' => '-n (head)', 'role' => 'Nombre de lignes affichées.', 'effect_if_increased' => 'Une grande valeur inonde le terminal sur un gros fichier.', 'starting_value' => '5 à 10'],
                    ['name' => '-d et -f (cut)', 'role' => 'Séparateur de colonnes et numéro de la colonne à extraire.', 'effect_if_increased' => 'Pour un CSV français, -d ";" ; cut ne gère pas les séparateurs placés entre guillemets.', 'starting_value' => '-d "," -f 5'],
                    ['name' => '2>&1', 'role' => 'Redirige les erreurs au même endroit que la sortie normale.', 'effect_if_increased' => 'Sans lui, les messages d’erreur restent dans le terminal et le journal est incomplet.', 'starting_value' => 'Pour tout script lancé sans surveillance'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'optimisation-maximum-vraisemblance',
        'title' => 'Optimisation et maximum de vraisemblance',
        'level' => 'avance',
        'summary' => 'Estimer un modèle en minimisant une fonction de perte : log-vraisemblance négative, convexité, régularisation, avec scipy.optimize.minimize et optim en R.',
        'principle' => 'Presque tous les modèles s’estiment en résolvant un problème d’optimisation : chercher les paramètres qui rendent une fonction de perte la plus petite possible. Le maximum de vraisemblance choisit les paramètres sous lesquels les données observées étaient les plus probables. Pour une régression logistique, la vraisemblance est le produit des probabilités p ou 1 − p attribuées à chaque observation ; on préfère minimiser son opposé en logarithme, la log-vraisemblance négative (NLL), qui transforme le produit en somme et se calcule sans perte de précision. Cette fonction est convexe : elle a la forme d’un bol, donc un seul minimum, que tout algorithme de descente bien réglé atteint quel que soit le point de départ. La régularisation ajoute à la perte une pénalité sur la taille des coefficients, ici lambda / 2 fois la somme de leurs carrés (pénalité ridge, ou L2) : plus lambda est grand, plus les coefficients sont tirés vers 0, ce qui limite le surapprentissage (overfitting). Les algorithmes quasi-Newton comme BFGS utilisent le gradient (le vecteur des dérivées) pour choisir la direction et la longueur de chaque pas ; fournir le gradient exact les rend plus rapides et plus précis. Enfin, la courbure de la perte au minimum (la matrice hessienne) donne les écarts-types des estimateurs.',
        'when_to_use' => [
            'Pour estimer un modèle qui n’existe pas tout fait dans une librairie (loi de probabilité particulière, perte sur mesure).',
            'Pour comprendre ce que font réellement glm, LogisticRegression ou un réseau de neurones lorsqu’ils « s’entraînent ».',
            'Pour ajouter une contrainte ou une pénalité à un modèle classique et observer son effet sur les coefficients.',
        ],
        'when_to_avoid' => [
            'Quand une fonction éprouvée existe (glm, statsmodels, scikit-learn) : elle gère déjà les cas difficiles et calcule les tests.',
            'Quand la perte n’est pas convexe (mélanges, réseaux de neurones) : le résultat dépend du point de départ ; il faut alors relancer depuis plusieurs points.',
            'Quand les variables ne sont pas à la même échelle et que vous pénalisez : standardisez-les d’abord, sinon la pénalité touche inégalement les coefficients.',
        ],
        'result_reading' => 'Vous obtenez trois lignes, une par valeur de lambda. Vérifiez d’abord que l’optimisation a convergé : convergé=True en Python, convergence = 0 en R (toute autre valeur signale un arrêt prématuré). Le nombre d’itérations de BFGS est de l’ordre de la dizaine pour un problème aussi simple. Sans pénalité, les coefficients estimés doivent être proches des vraies valeurs (−0,5 ; 1,5 ; −2,0), à quelques dixièmes près : l’écart vient du hasard de l’échantillon de 500 observations. Quand lambda augmente, les deux pentes se rapprochent de 0 alors que la constante, non pénalisée, varie peu ; la valeur NLL affichée (perte plus pénalité) augmente, car on accepte un moins bon ajustement en échange de coefficients plus petits. Les écarts-types sont de l’ordre du dixième. En R, la colonne optim doit coïncider avec la colonne glm à la troisième décimale près : si ce n’est pas le cas, le gradient est probablement faux. Les chiffres Python et R diffèrent entre eux, car les deux générateurs aléatoires ne produisent pas les mêmes données.',
        'report_sentence' => 'Les paramètres ont été estimés par maximum de vraisemblance (algorithme BFGS) ; sans pénalité, les estimations coïncident avec celles de glm, et une pénalité ridge de lambda = 10 réduit les pentes de [valeurs] à [valeurs].',
        'common_errors' => [
            'Maximiser au lieu de minimiser : minimize et optim cherchent un minimum, il faut donc leur donner la log-vraisemblance négative (ou control = list(fnscale = -1) dans optim).',
            'Calculer log(1 + exp(z)) directement : pour z grand, exp(z) déborde et la perte devient infinie. Utilisez np.logaddexp ou une forme stable.',
            'Fournir un gradient erroné : l’algorithme s’arrête ailleurs qu’au minimum. Comparez avec un gradient numérique (scipy.optimize.check_grad) ou avec le résultat de glm.',
            'Pénaliser la constante : cela décale toutes les probabilités prédites sans raison.',
            'Ignorer le statut de convergence et utiliser des paramètres obtenus après un arrêt prématuré.',
        ],
        'program_part' => $partie1,
        'visualization' => null,
        'taxonomies' => ['domaine-mathematiques', 'domaine-optimisation', 'objectif-classification', 'etape-entrainer', 'outil-scipy', 'outil-numpy', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-scipy',
                'language' => 'python',
                'libraries' => ['numpy', 'scipy'],
                'executed' => false,
                'target_versions' => ['Python 3.12', 'NumPy 2.1', 'SciPy 1.14'],
                'code' => <<<'PY'
import numpy as np
from scipy.optimize import minimize
from scipy.special import expit

# Données simulées : deux variables explicatives, coefficients connus
rng = np.random.default_rng(42)
n = 500
X = np.column_stack([np.ones(n), rng.normal(size=(n, 2))])   # colonne de 1 = constante
beta_vrai = np.array([-0.5, 1.5, -2.0])
y = rng.binomial(1, expit(X @ beta_vrai))


def nll(beta, X, y, lam):
    """Log-vraisemblance négative de la régression logistique, pénalisée (ridge)."""
    z = X @ beta
    perte = np.sum(np.logaddexp(0, z) - y * z)        # log(1 + exp(z)) sans débordement
    return perte + lam / 2 * np.sum(beta[1:] ** 2)    # la constante n'est pas pénalisée


def gradient(beta, X, y, lam):
    g = X.T @ (expit(X @ beta) - y)
    g[1:] += lam * beta[1:]
    return g


for lam in [0.0, 10.0, 100.0]:
    res = minimize(nll, x0=np.zeros(3), args=(X, y, lam), jac=gradient, method="BFGS")
    print(f"lambda={lam:>5}: convergé={res.success}, itérations={res.nit}, "
          f"beta={np.round(res.x, 3)}, NLL={res.fun:.2f}")

# Écarts-types (sans pénalité) : inverse de la matrice d'information de Fisher
res0 = minimize(nll, x0=np.zeros(3), args=(X, y, 0.0), jac=gradient, method="BFGS")
p = expit(X @ res0.x)
hessienne = X.T @ (X * (p * (1 - p))[:, None])
print("Écarts-types :", np.round(np.sqrt(np.diag(np.linalg.inv(hessienne))), 3))
PY,
                'explanations' => [
                    ['title' => 'Simuler des données dont on connaît la réponse', 'explanation' => 'On fabrique 500 observations avec deux variables normales et des coefficients choisis (−0,5 pour la constante, 1,5 et −2,0 pour les pentes). La colonne de 1 ajoutée par np.column_stack porte la constante. expit est la fonction logistique 1 / (1 + exp(−z)), qui transforme un score en probabilité ; rng.binomial tire 0 ou 1 avec cette probabilité. Connaître les vrais coefficients permet de vérifier l’estimation.', 'line_start' => 1, 'line_end' => 10],
                    ['title' => 'La fonction à minimiser', 'explanation' => 'Pour la régression logistique, la log-vraisemblance négative s’écrit, pour chaque observation, log(1 + exp(z)) − y z avec z = X beta. np.logaddexp(0, z) calcule log(exp(0) + exp(z)) sans débordement numérique. On ajoute la pénalité ridge lam / 2 fois la somme des carrés des pentes ; beta[1:] exclut la constante.', 'line_start' => 13, 'line_end' => 17],
                    ['title' => 'Le gradient exact', 'explanation' => 'La dérivée de la perte par rapport à beta vaut X transposée fois (p − y), où p est la probabilité prédite : c’est l’écart entre prédiction et observation, pondéré par les variables. La pénalité ajoute lam fois beta, sauf pour la constante. Ce gradient est passé à l’optimiseur par l’argument jac.', 'line_start' => 20, 'line_end' => 23],
                    ['title' => 'Minimiser pour plusieurs pénalités', 'explanation' => 'minimize part de x0 (trois zéros), transmet les arguments supplémentaires args à nll et gradient, et applique l’algorithme BFGS. L’objet renvoyé contient success (convergence), nit (nombre d’itérations), x (les paramètres trouvés) et fun (la valeur de la perte au minimum). La boucle montre l’effet de lambda sur les coefficients.', 'line_start' => 26, 'line_end' => 29],
                    ['title' => 'Écarts-types par la courbure', 'explanation' => 'Au maximum de vraisemblance, la hessienne de la NLL (matrice des dérivées secondes) vaut X transposée fois W fois X, avec W diagonale de terme p (1 − p). Son inverse estime la matrice de variance des coefficients ; la racine de sa diagonale donne les écarts-types, les mêmes que ceux affichés par un logiciel de statistique. On utilise la hessienne exacte plutôt que res.hess_inv, qui n’est qu’une approximation construite par BFGS.', 'line_start' => 31, 'line_end' => 35],
                ],
                'parameters' => [
                    ['name' => 'lam', 'role' => 'Force de la pénalité ridge.', 'effect_if_increased' => 'Les pentes se rapprochent de 0 : le modèle est plus stable mais plus biaisé.', 'starting_value' => '0, puis une grille (1, 10, 100) évaluée par validation croisée'],
                    ['name' => 'x0', 'role' => 'Point de départ de l’optimisation.', 'effect_if_increased' => 'Sans effet sur le résultat pour une perte convexe ; un départ éloigné allonge seulement le calcul.', 'starting_value' => 'Un vecteur de zéros'],
                    ['name' => 'method', 'role' => 'Algorithme d’optimisation.', 'effect_if_increased' => '"L-BFGS-B" économise la mémoire et accepte des bornes ; "Nelder-Mead" se passe du gradient mais est plus lent.', 'starting_value' => '"BFGS"'],
                    ['name' => 'jac', 'role' => 'Fonction qui calcule le gradient.', 'effect_if_increased' => 'Sans elle, SciPy approche le gradient par différences finies : plus d’appels à la fonction et moins de précision.', 'starting_value' => 'Le gradient exact quand on sait le calculer'],
                ],
            ],
            [
                'slug' => 'r-optim',
                'language' => 'r',
                'libraries' => ['stats'],
                'executed' => false,
                'target_versions' => ['R 4.5'],
                'code' => <<<'RCODE'
set.seed(42)
n <- 500
X <- cbind(1, matrix(rnorm(n * 2), ncol = 2))     # colonne de 1 = constante
beta_vrai <- c(-0.5, 1.5, -2.0)
y <- rbinom(n, 1, plogis(drop(X %*% beta_vrai)))

# Log-vraisemblance négative pénalisée (la constante n'est pas pénalisée)
nll <- function(beta, X, y, lam) {
  z <- drop(X %*% beta)
  perte <- sum(pmax(z, 0) + log1p(exp(-abs(z))) - y * z)   # log(1 + exp(z)) stable
  perte + lam / 2 * sum(beta[-1]^2)
}

gradient <- function(beta, X, y, lam) {
  g <- drop(crossprod(X, plogis(drop(X %*% beta)) - y))
  g[-1] <- g[-1] + lam * beta[-1]
  g
}

for (lam in c(0, 10, 100)) {
  res <- optim(par = rep(0, 3), fn = nll, gr = gradient, X = X, y = y, lam = lam,
               method = "BFGS")
  cat(sprintf("lambda = %5.1f : convergence = %d, beta = %s, NLL = %.2f\n",
              lam, res$convergence, paste(round(res$par, 3), collapse = " "), res$value))
}

# Sans pénalité : écarts-types par la hessienne, et comparaison avec glm
res0 <- optim(rep(0, 3), nll, gradient, X = X, y = y, lam = 0,
              method = "BFGS", hessian = TRUE)
print(round(sqrt(diag(solve(res0$hessian))), 3))
modele <- glm(y ~ X[, 2] + X[, 3], family = binomial)
print(round(cbind(optim = res0$par, glm = coef(modele)), 3))
RCODE,
                'explanations' => [
                    ['title' => 'Simuler les données', 'explanation' => 'set.seed(42) rend la simulation reproductible. cbind(1, …) ajoute la colonne de 1 de la constante devant deux variables normales. plogis est la fonction logistique ; drop transforme la matrice à une colonne produite par %*% en simple vecteur. rbinom tire les 0 et les 1.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'La perte, écrite de façon stable', 'explanation' => 'La NLL de la régression logistique est la somme de log(1 + exp(z)) − y z. L’écriture max(z, 0) + log1p(exp(−|z|)) donne la même valeur sans jamais calculer l’exponentielle d’un grand nombre. beta[-1] désigne tous les coefficients sauf le premier : la constante échappe à la pénalité.', 'line_start' => 7, 'line_end' => 12],
                    ['title' => 'Le gradient', 'explanation' => 'crossprod(X, v) calcule t(X) %*% v plus efficacement. Le gradient est la somme des écarts (probabilité prédite moins observation) pondérés par les variables, plus lam fois les pentes.', 'line_start' => 14, 'line_end' => 18],
                    ['title' => 'Optimiser avec optim', 'explanation' => 'optim reçoit le point de départ par, la fonction fn, son gradient gr et l’algorithme. Les arguments X, y et lam, qui ne sont pas des arguments d’optim, sont transmis tels quels à fn et gr. Le résultat contient par (les paramètres), value (la perte au minimum) et convergence (0 en cas de succès). sprintf met en forme une ligne par valeur de lambda.', 'line_start' => 20, 'line_end' => 25],
                    ['title' => 'Écarts-types et contrôle avec glm', 'explanation' => 'Avec hessian = TRUE, optim calcule numériquement la hessienne au minimum ; solve l’inverse et la racine de sa diagonale donne les écarts-types. On réestime ensuite le même modèle avec glm(family = binomial) : les deux colonnes doivent coïncider, ce qui valide la fonction de perte et le gradient.', 'line_start' => 27, 'line_end' => 32],
                ],
                'parameters' => [
                    ['name' => 'lam', 'role' => 'Force de la pénalité ridge.', 'effect_if_increased' => 'Coefficients plus petits, variance plus faible, biais plus fort.', 'starting_value' => '0, puis une grille choisie par validation croisée'],
                    ['name' => 'method', 'role' => 'Algorithme d’optimisation d’optim.', 'effect_if_increased' => 'Par défaut, optim utilise "Nelder-Mead", sans gradient et souvent moins précis ; "L-BFGS-B" accepte des bornes lower et upper.', 'starting_value' => '"BFGS"'],
                    ['name' => 'hessian', 'role' => 'Demande le calcul de la hessienne au point trouvé.', 'effect_if_increased' => 'TRUE ajoute un petit coût de calcul mais donne les écarts-types.', 'starting_value' => 'TRUE pour l’estimation finale'],
                    ['name' => 'control', 'role' => 'Réglages fins (non modifiés ici) : maxit, reltol, fnscale.', 'effect_if_increased' => 'Augmenter maxit aide quand convergence vaut 1 (nombre maximal d’itérations atteint).', 'starting_value' => 'Valeurs par défaut'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'programmation-objet-python',
        'title' => 'Programmation orientée objet en Python (et classes S3 et R5 en R)',
        'level' => 'intermediaire',
        'summary' => 'Écrire des classes avec attributs et méthodes, utiliser l’héritage, et comprendre pourquoi tous les modèles de scikit-learn partagent fit, transform et predict.',
        'principle' => 'Une classe est un modèle qui décrit un type d’objet : les données qu’il garde (ses attributs) et ce qu’il sait faire (ses méthodes). Un objet est un exemplaire concret de la classe. En Python, la méthode __init__ reçoit les réglages au moment de la création, et self désigne l’objet lui-même. L’héritage permet d’écrire une classe enfant qui reprend tout ce que fait la classe parente et n’en modifie qu’une partie ; super() appelle la version du parent. scikit-learn repose entièrement sur ce mécanisme : chaque modèle est un objet qui reçoit ses hyperparamètres dans __init__, apprend avec fit (les attributs appris finissent par un tiret bas, comme coef_), puis applique ce qu’il a appris avec transform ou predict. Parce que tous les objets respectent cette même interface, on peut les enchaîner dans un Pipeline, les comparer ou les régler avec GridSearchCV sans rien changer au code. R a plusieurs systèmes d’objets : S3, très léger, sur lequel reposent lm, glm et print ; et R5 (Reference Classes), plus proche des classes de Python.',
        'when_to_use' => [
            'Pour écrire votre propre étape de préparation ou votre propre modèle et la brancher dans un Pipeline scikit-learn.',
            'Pour regrouper des données et les fonctions qui les manipulent quand un projet grandit (un connecteur de base de données, un rapport).',
            'Pour lire la documentation et le code source des librairies, qui sont presque toutes écrites en objets.',
        ],
        'when_to_avoid' => [
            'Pour un traitement simple et linéaire : quelques fonctions bien nommées suffisent et se testent plus facilement.',
            'Pour une transformation qui existe déjà (StandardScaler, FunctionTransformer) : réutilisez-la plutôt que de la réécrire.',
            'Pour créer de longues chaînes d’héritage : au-delà de deux niveaux, le code devient difficile à suivre.',
        ],
        'result_reading' => 'En Python, la première ligne affichée est 2.5 : get_params retrouve le réglage borne de l’étape nommée automatiquement standardiseurborne, ce qui prouve que GridSearchCV pourrait le faire varier. La deuxième ligne contient les quatre moyennes apprises par fit, celles des mesures d’iris (environ 5,84 ; 3,06 ; 3,76 et 1,20 cm). La troisième est l’exactitude (accuracy) du pipeline sur les données d’entraînement, élevée car iris est un problème facile et parce qu’elle est mesurée sur les données qui ont servi à apprendre : ce n’est pas une estimation de la performance. En R, print(st) affiche le message de la méthode print.standardiseur suivi des quatre moyennes ; predict renvoie les trois premières lignes centrées et réduites (valeurs de l’ordre de −1,5 à 1) ; class(lm(…)) renvoie "lm", la classe S3 qui fait que print et summary savent afficher une régression. Le compteur R5 affiche « Valeur : 6 », preuve que l’objet a été modifié en place par les deux appels enchaînés.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier self comme premier paramètre d’une méthode Python, ou oublier self. devant un attribut : la valeur n’est pas conservée dans l’objet.',
            'Faire des calculs dans __init__ d’un estimateur scikit-learn : get_params et clone attendent que __init__ stocke les paramètres sans les modifier.',
            'Ne pas renvoyer self à la fin de fit : l’écriture fit(X).transform(X) et les pipelines échouent.',
            'Oublier super().__init__ dans une classe enfant : les attributs du parent ne sont pas créés.',
            'En R S3, nommer une fonction avec un point (print.resultat) sans vouloir créer de méthode : R la considère comme la méthode print de la classe resultat.',
        ],
        'program_part' => $partie2,
        'visualization' => 'pipeline',
        'taxonomies' => ['domaine-langages', 'objectif-manipuler', 'etape-preparer', 'outil-scikit-learn', 'outil-numpy', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-scikit-learn',
                'language' => 'python',
                'libraries' => ['numpy', 'scikit-learn'],
                'executed' => false,
                'target_versions' => ['Python 3.12', 'NumPy 2.1', 'scikit-learn 1.6'],
                'code' => <<<'PY'
import numpy as np
from sklearn.base import BaseEstimator, TransformerMixin
from sklearn.datasets import load_iris
from sklearn.linear_model import LogisticRegression
from sklearn.pipeline import make_pipeline


class Standardiseur(BaseEstimator, TransformerMixin):
    """Centre et réduit chaque colonne, comme StandardScaler."""

    def __init__(self, avec_moyenne=True):
        self.avec_moyenne = avec_moyenne      # un paramètre est stocké tel quel

    def fit(self, X, y=None):
        X = np.asarray(X, dtype=float)
        self.moyenne_ = X.mean(axis=0) if self.avec_moyenne else np.zeros(X.shape[1])
        self.ecart_type_ = X.std(axis=0)
        self.ecart_type_[self.ecart_type_ == 0] = 1.0   # évite une division par zéro
        return self                            # permet d'écrire fit(X).transform(X)

    def transform(self, X):
        X = np.asarray(X, dtype=float)
        return (X - self.moyenne_) / self.ecart_type_


class StandardiseurBorne(Standardiseur):
    """Hérite de Standardiseur et plafonne les valeurs extrêmes après réduction."""

    def __init__(self, avec_moyenne=True, borne=3.0):
        super().__init__(avec_moyenne=avec_moyenne)
        self.borne = borne

    def transform(self, X):
        return np.clip(super().transform(X), -self.borne, self.borne)


X, y = load_iris(return_X_y=True)
modele = make_pipeline(StandardiseurBorne(borne=2.5), LogisticRegression(max_iter=1000))
modele.fit(X, y)
print(modele.get_params()["standardiseurborne__borne"])
print(modele[0].moyenne_.round(2))
print(round(modele.score(X, y), 3))
PY,
                'explanations' => [
                    ['title' => 'Les classes de base de scikit-learn', 'explanation' => 'BaseEstimator fournit get_params et set_params, qui lisent automatiquement les paramètres de __init__ ; TransformerMixin fournit fit_transform, qui enchaîne fit puis transform. Hériter de ces deux classes suffit pour qu’un objet maison fonctionne dans un Pipeline.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Une classe et son constructeur', 'explanation' => 'class Standardiseur(…) déclare la classe et ses parents entre parenthèses. La chaîne entre triples guillemets est sa documentation (docstring). __init__ est appelée à la création de l’objet : elle range le réglage avec_moyenne dans l’attribut du même nom, sans le transformer, comme l’exige scikit-learn.', 'line_start' => 8, 'line_end' => 12],
                    ['title' => 'Apprendre puis appliquer', 'explanation' => 'fit calcule et stocke ce qu’il faut retenir des données d’entraînement : moyenne_ et ecart_type_, avec le tiret bas final qui signale un attribut appris. Il renvoie self. transform applique ces valeurs à n’importe quel tableau, par exemple des données de test, sans rien recalculer : c’est ce qui évite les fuites de données.', 'line_start' => 14, 'line_end' => 23],
                    ['title' => 'Hériter et modifier une méthode', 'explanation' => 'StandardiseurBorne(Standardiseur) hérite de fit sans le réécrire. Son __init__ ajoute le paramètre borne et appelle super().__init__ pour que le parent initialise sa partie. Sa méthode transform réutilise celle du parent avec super().transform, puis np.clip ramène toute valeur au-delà de plus ou moins borne écarts-types.', 'line_start' => 26, 'line_end' => 34],
                    ['title' => 'Utiliser l’objet comme un composant scikit-learn', 'explanation' => 'make_pipeline enchaîne la classe maison et une régression logistique ; chaque étape reçoit un nom en minuscules tiré du nom de la classe. Après fit, get_params()["standardiseurborne__borne"] montre que le paramètre est accessible comme celui de n’importe quel modèle, modele[0] donne accès à la première étape et à ses attributs appris, et score calcule l’exactitude.', 'line_start' => 37, 'line_end' => 42],
                ],
                'parameters' => [
                    ['name' => 'avec_moyenne', 'role' => 'Centre ou non les colonnes avant la réduction.', 'effect_if_increased' => 'False garde les données positives (utile pour des matrices creuses) mais ne les centre pas.', 'starting_value' => 'True'],
                    ['name' => 'borne', 'role' => 'Valeur maximale, en écarts-types, après réduction.', 'effect_if_increased' => 'Une borne grande ne plafonne presque rien ; une borne petite écrase beaucoup de valeurs et perd de l’information.', 'starting_value' => '3.0'],
                    ['name' => 'max_iter', 'role' => 'Nombre maximal d’itérations de la régression logistique.', 'effect_if_increased' => 'Évite l’avertissement de non-convergence, au prix d’un calcul un peu plus long.', 'starting_value' => '1000'],
                ],
            ],
            [
                'slug' => 'r-s3-r5',
                'language' => 'r',
                'libraries' => ['methods'],
                'executed' => false,
                'target_versions' => ['R 4.5'],
                'code' => <<<'RCODE'
# S3 : une liste munie d'un attribut "class", et des méthodes génériques
standardiseur <- function(donnees) {
  objet <- list(moyenne = colMeans(donnees), ecart_type = apply(donnees, 2, sd))
  class(objet) <- "standardiseur"
  objet
}

print.standardiseur <- function(x, ...) {
  cat("Standardiseur pour", length(x$moyenne), "variables\n")
  print(round(x$moyenne, 2))
  invisible(x)
}

predict.standardiseur <- function(object, newdata, ...) {
  scale(newdata, center = object$moyenne, scale = object$ecart_type)
}

st <- standardiseur(iris[, 1:4])
print(st)                                   # appelle print.standardiseur
print(head(predict(st, iris[, 1:4]), 3))    # appelle predict.standardiseur
print(class(lm(Sepal.Length ~ Sepal.Width, data = iris)))   # lm suit le même principe

# R5 (Reference Classes) : objets modifiables en place, proches des classes Python
Compteur <- setRefClass("Compteur",
  fields = list(n = "numeric"),
  methods = list(
    ajouter = function(k = 1) {
      n <<- n + k
      invisible(.self)
    },
    afficher = function() cat("Valeur :", n, "\n")
  )
)
cpt <- Compteur$new(n = 0)
cpt$ajouter()$ajouter(5)
cpt$afficher()
RCODE,
                'explanations' => [
                    ['title' => 'Créer un objet S3', 'explanation' => 'En S3, un objet est une simple liste à laquelle on donne une classe avec class(objet) <- "standardiseur". La fonction standardiseur joue le rôle de fit : elle calcule les moyennes (colMeans) et les écarts-types (apply sur les colonnes, MARGIN = 2) et les range dans l’objet.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Écrire des méthodes', 'explanation' => 'Une méthode S3 est une fonction nommée générique.classe. Quand on appelle print(st), R regarde la classe de st et exécute print.standardiseur ; de même pour predict. invisible(x) renvoie l’objet sans l’afficher une seconde fois. scale centre et réduit avec les valeurs apprises, comme transform en Python.', 'line_start' => 8, 'line_end' => 16],
                    ['title' => 'Utiliser l’objet', 'explanation' => 'On crée l’objet sur les quatre mesures d’iris, on l’affiche, puis on transforme les données. La dernière ligne montre que lm renvoie lui aussi un objet de classe "lm" : print, summary, plot et predict ont chacun une méthode pour cette classe.', 'line_start' => 18, 'line_end' => 21],
                    ['title' => 'Une classe R5', 'explanation' => 'setRefClass déclare une classe avec ses champs (fields, ici n de type numérique) et ses méthodes. Dans une méthode, <<- modifie le champ de l’objet lui-même, et .self désigne l’objet, comme self en Python. Renvoyer invisible(.self) permet d’enchaîner les appels.', 'line_start' => 23, 'line_end' => 33],
                    ['title' => 'Modifier l’objet en place', 'explanation' => 'Compteur$new crée un objet. Contrairement aux objets R habituels, qui sont copiés quand on les modifie, un objet R5 est modifié en place : après les deux appels à ajouter, le même objet cpt vaut 6.', 'line_start' => 34, 'line_end' => 36],
                ],
                'parameters' => [
                    ['name' => 'class', 'role' => 'Nom de la classe S3, qui détermine la méthode appelée.', 'effect_if_increased' => 'Un vecteur de plusieurs classes, c("enfant", "parent"), crée un héritage : R cherche d’abord la méthode de l’enfant.', 'starting_value' => '"standardiseur"'],
                    ['name' => 'fields', 'role' => 'Champs d’une classe R5 et leur type.', 'effect_if_increased' => 'Affecter une valeur d’un autre type provoque une erreur, ce qui protège l’objet.', 'starting_value' => 'list(n = "numeric")'],
                    ['name' => 'k', 'role' => 'Valeur ajoutée par la méthode ajouter.', 'effect_if_increased' => 'Le compteur augmente plus vite.', 'starting_value' => '1'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'numpy-vectorisation-broadcasting',
        'title' => 'NumPy : tableaux, vectorisation et broadcasting',
        'level' => 'debutant',
        'summary' => 'Créer des tableaux NumPy, calculer sans boucle (vectorisation), agréger par axe et combiner des tableaux de formes différentes (broadcasting), avec l’équivalent vectoriel en R.',
        'principle' => 'NumPy est la librairie de calcul numérique sur laquelle reposent pandas, scikit-learn et SciPy. Son objet central, le ndarray, est un tableau de valeurs toutes du même type (par exemple des nombres décimaux float64), rangées de façon contiguë en mémoire. Sa forme (shape) donne le nombre d’éléments dans chaque dimension : (5,) pour un vecteur, (3, 4) pour une matrice de 3 lignes et 4 colonnes. La vectorisation consiste à écrire une opération sur le tableau entier (notes * 5) plutôt qu’une boucle sur ses éléments : le calcul est alors fait en C, des dizaines de fois plus vite qu’en Python pur. Les agrégations prennent un argument axis : axis=0 agrège le long des lignes et donne un résultat par colonne, axis=1 un résultat par ligne. Le broadcasting (diffusion) est la règle qui permet de combiner deux tableaux de formes différentes : NumPy compare les dimensions en partant de la droite, et une dimension de taille 1 (ou absente) est étirée pour s’adapter à l’autre. R est vectoriel par nature ; il remplace le broadcasting par le recyclage des vecteurs et par des fonctions comme sweep et outer.',
        'when_to_use' => [
            'Pour tout calcul numérique sur des vecteurs et des matrices : centrer des données, calculer des distances, simuler des tirages.',
            'Pour remplacer une boucle Python lente par une opération sur tout le tableau.',
            'Pour préparer les tableaux que scikit-learn attend en entrée (X de forme (n, p), y de forme (n,)).',
        ],
        'when_to_avoid' => [
            'Pour des données à colonnes de types différents (texte, dates, nombres) avec des noms de colonnes : un DataFrame pandas ou polars est plus adapté.',
            'Pour des tableaux qui ne tiennent pas en mémoire : passez à un traitement par morceaux, à Dask ou à une base de données.',
            'Quand la vectorisation devient illisible (indices compliqués) : une boucle claire sur un petit tableau vaut mieux qu’une ligne incompréhensible.',
        ],
        'result_reading' => 'La première ligne doit afficher float64 (5,) : un vecteur de cinq nombres décimaux. La matrice contient les entiers de 0 à 11 sur 3 lignes et 4 colonnes, remplie ligne par ligne. notes * 5 multiplie chaque note : 62.5, 40, 77.5, 50 et 85. La moyenne vaut 12.6 et l’écart-type corrigé environ 3.73. Le masque garde les notes supérieures ou égales à 10 (12.5, 15.5, 10 et 17). Les sommes par colonne valent 12, 15, 18 et 21, les sommes par ligne 6, 22 et 38 : si vous obtenez l’inverse, vous avez confondu les axes. La matrice centrée a une première ligne de −4, une deuxième de 0 et une troisième de 4, car chaque colonne a perdu sa moyenne. Le produit (3, 1) par (1, 4) donne une table de multiplication de 3 lignes et 4 colonnes. Enfin, True (TRUE en R) confirme que boucle et calcul vectorisé donnent le même total ; si vous chronométrez les deux, la boucle est nettement plus lente. En R, 1:6 + c(10, 20) donne 11 22 13 24 15 26 : le vecteur court est répété.',
        'report_sentence' => null,
        'common_errors' => [
            'Confondre axis=0 et axis=1 : axis=0 « écrase » les lignes et donne un résultat par colonne.',
            'Créer une copie quand on croit modifier, ou l’inverse : une tranche (matrice[0]) est une vue, la modifier change le tableau d’origine. Utilisez .copy() en cas de doute.',
            'Additionner un vecteur de forme (3,) à une matrice (3, 4) : le broadcasting échoue, car il aligne les dimensions par la droite. Il faut un tableau (3, 1), obtenu avec v[:, None].',
            'Utiliser and et or sur des tableaux : il faut & et |, avec des parenthèses autour de chaque condition.',
            'En R, compter sur le recyclage avec des longueurs non multiples : R recycle quand même et n’émet qu’un avertissement.',
        ],
        'program_part' => $partie2,
        'visualization' => null,
        'taxonomies' => ['domaine-langages', 'domaine-mathematiques', 'objectif-manipuler', 'etape-preparer', 'outil-numpy', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-numpy',
                'language' => 'python',
                'libraries' => ['numpy'],
                'executed' => false,
                'target_versions' => ['Python 3.12', 'NumPy 2.1'],
                'code' => <<<'PY'
import numpy as np

# Créer des tableaux
notes = np.array([12.5, 8.0, 15.5, 10.0, 17.0])
print(notes.dtype, notes.shape)
matrice = np.arange(12).reshape(3, 4)        # 3 lignes, 4 colonnes
print(matrice)

# Vectorisation : l'opération s'applique à tous les éléments, sans boucle
print(notes * 5)
print(notes.mean(), notes.std(ddof=1))
print(notes[notes >= 10])                   # sélection par masque booléen

# Agrégation selon un axe
print(matrice.sum(axis=0))                  # une somme par colonne
print(matrice.sum(axis=1))                  # une somme par ligne

# Broadcasting : (3, 4) moins (4,) retire à chaque colonne sa moyenne
centree = matrice - matrice.mean(axis=0)
print(centree)

# (3, 1) fois (1, 4) donne un tableau (3, 4)
lignes = np.array([[1], [2], [3]])
colonnes = np.array([[10, 20, 30, 40]])
print(lignes * colonnes)

# Boucle Python contre calcul vectorisé sur un million de valeurs
rng = np.random.default_rng(42)
x = rng.normal(size=1_000_000)
total_boucle = 0.0
for v in x:                                  # lent : une opération Python par élément
    total_boucle += v * v
total_vecteur = np.dot(x, x)                 # rapide : une seule opération en C
print(np.isclose(total_boucle, total_vecteur))
PY,
                'explanations' => [
                    ['title' => 'Créer des tableaux', 'explanation' => 'np.array convertit une liste Python en tableau. dtype donne le type commun des éléments, shape la forme. np.arange(12) produit les entiers de 0 à 11 et reshape(3, 4) les range en 3 lignes de 4 colonnes, ligne par ligne.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Calculer sans boucle', 'explanation' => 'notes * 5 multiplie chaque élément. mean et std calculent la moyenne et l’écart-type ; ddof=1 divise par n − 1 (écart-type d’échantillon, celui de R et de pandas) au lieu de n. notes >= 10 produit un tableau de booléens, le masque, qui sert ensuite d’index pour ne garder que les éléments vrais.', 'line_start' => 9, 'line_end' => 12],
                    ['title' => 'Agréger par axe', 'explanation' => 'axis=0 parcourt les lignes et renvoie un résultat par colonne (4 valeurs) ; axis=1 parcourt les colonnes et renvoie un résultat par ligne (3 valeurs). La même logique vaut pour mean, std, max ou argmax.', 'line_start' => 14, 'line_end' => 16],
                    ['title' => 'Le broadcasting', 'explanation' => 'matrice.mean(axis=0) a la forme (4,). Pour la soustraire à une matrice (3, 4), NumPy aligne les formes par la droite : 4 avec 4, puis la dimension manquante est étirée sur les 3 lignes. C’est ainsi que l’on centre des données en une ligne. Dans le second exemple, une colonne (3, 1) et une ligne (1, 4) sont toutes deux étirées pour former un tableau (3, 4) : chaque case vaut le produit de son numéro de ligne et de sa valeur de colonne.', 'line_start' => 18, 'line_end' => 25],
                    ['title' => 'Mesurer l’intérêt de la vectorisation', 'explanation' => 'On calcule la somme des carrés d’un million de valeurs de deux façons. La boucle exécute un million d’instructions Python ; np.dot fait le même calcul en une seule opération compilée. np.isclose compare les deux résultats avec une tolérance, car l’ordre des additions diffère et les derniers chiffres décimaux peuvent changer.', 'line_start' => 27, 'line_end' => 34],
                ],
                'parameters' => [
                    ['name' => 'axis', 'role' => 'Dimension le long de laquelle on agrège.', 'effect_if_increased' => 'axis=1 donne un résultat par ligne au lieu d’un résultat par colonne ; axis=None agrège tout le tableau.', 'starting_value' => '0'],
                    ['name' => 'ddof', 'role' => 'Correction du nombre de degrés de liberté dans std et var.', 'effect_if_increased' => 'ddof=1 donne l’écart-type d’échantillon, un peu plus grand que celui obtenu avec ddof=0.', 'starting_value' => '1 pour décrire un échantillon'],
                    ['name' => 'reshape', 'role' => 'Nouvelle forme du tableau, sans changer ses valeurs.', 'effect_if_increased' => 'Le produit des dimensions doit rester égal au nombre d’éléments ; -1 laisse NumPy calculer une dimension.', 'starting_value' => '(3, 4)'],
                ],
            ],
            [
                'slug' => 'r-base',
                'language' => 'r',
                'libraries' => ['base'],
                'executed' => false,
                'target_versions' => ['R 4.5'],
                'code' => <<<'RCODE'
# Créer des vecteurs et des matrices
notes <- c(12.5, 8.0, 15.5, 10.0, 17.0)
print(c(class(notes), length(notes)))
matrice <- matrix(0:11, nrow = 3, byrow = TRUE)   # rempli ligne par ligne, comme NumPy
print(matrice)

# Vectorisation : R est vectoriel par nature
print(notes * 5)
print(c(mean(notes), sd(notes)))
print(notes[notes >= 10])

# Agrégation par colonne et par ligne
print(colSums(matrice))
print(rowSums(matrice))

# Équivalents du broadcasting : sweep() et outer()
centree <- sweep(matrice, 2, colMeans(matrice))   # retire à chaque colonne sa moyenne
print(centree)
print(outer(1:3, c(10, 20, 30, 40)))
print(1:6 + c(10, 20))           # recyclage : le vecteur court est répété

# Boucle contre calcul vectorisé sur un million de valeurs
set.seed(42)
x <- rnorm(1e6)
total_boucle <- 0
for (v in x) total_boucle <- total_boucle + v * v
total_vecteur <- sum(x * x)
print(all.equal(total_boucle, total_vecteur))
RCODE,
                'explanations' => [
                    ['title' => 'Vecteurs et matrices', 'explanation' => 'En R, même un nombre seul est un vecteur ; c() en crée un plus long. matrix range les valeurs colonne par colonne par défaut ; byrow = TRUE les range ligne par ligne, comme reshape en NumPy.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Opérations vectorisées', 'explanation' => 'Les opérateurs arithmétiques, mean, sd et la sélection par condition s’appliquent directement au vecteur entier. sd divise par n − 1, comme ddof=1 en NumPy.', 'line_start' => 7, 'line_end' => 10],
                    ['title' => 'Agrégations', 'explanation' => 'colSums et rowSums (et leurs cousines colMeans et rowMeans) sont les équivalents rapides de sum(axis=0) et sum(axis=1). Pour une autre fonction, apply(matrice, 2, f) l’applique à chaque colonne.', 'line_start' => 12, 'line_end' => 14],
                    ['title' => 'Remplacer le broadcasting', 'explanation' => 'sweep(matrice, 2, v) soustrait (par défaut) le vecteur v à chaque colonne (MARGIN = 2) ; scale(matrice, scale = FALSE) ferait de même. outer(a, b) construit la table de tous les produits a[i] * b[j], comme le produit (3, 1) par (1, 4) de NumPy. La dernière ligne illustre le recyclage : le vecteur court c(10, 20) est répété pour atteindre la longueur 6.', 'line_start' => 16, 'line_end' => 20],
                    ['title' => 'Boucle ou vecteur', 'explanation' => 'La boucle for parcourt le million de valeurs une à une ; sum(x * x) fait le même calcul en code compilé. all.equal compare les deux nombres avec une tolérance et renvoie TRUE s’ils sont égaux à la précision numérique près.', 'line_start' => 22, 'line_end' => 28],
                ],
                'parameters' => [
                    ['name' => 'byrow', 'role' => 'Ordre de remplissage de la matrice.', 'effect_if_increased' => 'FALSE (par défaut) remplit colonne par colonne : la matrice n’est plus la même qu’en NumPy.', 'starting_value' => 'TRUE pour reproduire NumPy'],
                    ['name' => 'MARGIN (sweep, apply)', 'role' => 'Dimension concernée : 1 pour les lignes, 2 pour les colonnes.', 'effect_if_increased' => '1 soustrait une valeur par ligne au lieu d’une valeur par colonne.', 'starting_value' => '2'],
                    ['name' => 'FUN (sweep)', 'role' => 'Opération appliquée (non modifiée ici, soustraction par défaut).', 'effect_if_increased' => 'FUN = "/" divise chaque colonne, par exemple par son écart-type.', 'starting_value' => '"-"'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'polars-dataframes',
        'title' => 'Polars : une alternative rapide à pandas',
        'level' => 'intermediaire',
        'summary' => 'Lire, transformer et agréger un tableau avec Polars, ses expressions et son mode paresseux, puis comparer avec data.table en R.',
        'principle' => 'Polars est une librairie de DataFrames écrite en Rust, pensée pour la vitesse : elle utilise tous les cœurs du processeur et un format de données en colonnes (Apache Arrow). Sa syntaxe repose sur des expressions : pl.col("quantite") * pl.col("prix_unitaire") décrit un calcul, que Polars exécute ensuite dans un contexte (with_columns pour ajouter des colonnes, filter pour garder des lignes, group_by puis agg pour agréger). Il n’y a pas d’index de lignes comme dans pandas, ce qui évite bien des confusions. Polars propose aussi un mode paresseux (lazy) : avec scan_csv, rien n’est lu tout de suite ; Polars construit un plan de requête, l’optimise (il ne lit que les colonnes utiles et filtre le plus tôt possible), puis l’exécute à l’appel de collect(). Sur un petit fichier, la différence avec pandas est négligeable ; sur des millions de lignes, Polars est souvent plusieurs fois plus rapide et consomme moins de mémoire. En R, data.table joue un rôle comparable, avec une syntaxe très compacte.',
        'when_to_use' => [
            'Pour des fichiers de plusieurs centaines de mégaoctets ou plus, où pandas devient lent ou manque de mémoire.',
            'Pour des chaînes de transformations longues, que le mode paresseux optimise d’un bloc.',
            'Pour un nouveau projet de préparation de données où vous voulez une syntaxe explicite et sans index.',
        ],
        'when_to_avoid' => [
            'Quand la suite du travail repose sur des librairies qui attendent un DataFrame pandas (statsmodels, certains graphiques) : la conversion est possible, mais ajoute une étape.',
            'Pour un petit fichier dans un projet déjà écrit en pandas : changer d’outil n’apporte rien.',
            'Quand l’équipe ne connaît que pandas et que le volume ne pose pas de problème : la lisibilité pour tous compte plus que la vitesse.',
        ],
        'result_reading' => 'La lecture doit donner la forme (180, 6). Le schéma liste chaque colonne avec son type : date, magasin et categorie en String (texte), quantite en Int64 et prix_unitaire, chiffre_affaires en Float64. Si les prix apparaissent en String, l’option decimal_comma n’a pas été prise en compte. Le résumé contient au plus 9 lignes (3 magasins fois 3 catégories) ; head(5) affiche les cinq groupes au plus fort chiffre d’affaires, avec le nombre de lignes de chaque groupe (environ 20, moins les lignes sans quantité). explain() affiche le plan de requête de bas en haut : on doit y voir le filtre sur magasin appliqué au moment de la lecture du CSV (mention de sélection ou de projection dans le nœud de lecture), signe que l’optimisation a fonctionné. collect() renvoie ensuite trois lignes, une par catégorie, pour Lyon. La dernière ligne affiche la classe pandas.core.frame.DataFrame. En R, data.table doit produire les mêmes regroupements et les mêmes totaux.',
        'report_sentence' => null,
        'common_errors' => [
            'Écrire du code pandas en Polars : ventes["colonne"] = … ne fonctionne pas, on passe par with_columns et des expressions.',
            'Oublier que with_columns renvoie un nouveau tableau : sans réaffectation (ventes = ventes.with_columns(…)), la colonne ajoutée est perdue.',
            'Oublier collect() en mode paresseux : on affiche le plan de requête au lieu des données.',
            'Utiliser apply ou map_elements avec une fonction Python ligne par ligne : on perd tout l’avantage de vitesse. Cherchez l’expression Polars équivalente.',
            'Comparer les résultats à pandas sans tenir compte de l’ordre : group_by ne garantit pas l’ordre des groupes ; triez avant de comparer, ou passez maintain_order=True.',
        ],
        'program_part' => $partie2,
        'visualization' => null,
        'taxonomies' => ['domaine-langages', 'objectif-manipuler', 'etape-preparer', 'outil-polars', 'outil-data-table'],
        'variants' => [
            [
                'slug' => 'python-polars',
                'language' => 'python',
                'libraries' => ['polars'],
                'executed' => false,
                'target_versions' => ['Python 3.12', 'polars 1.20', 'pandas 2.2', 'pyarrow 18'],
                'code' => <<<'PY'
import polars as pl

# Lecture d'un CSV français : séparateur ;, décimale virgule
ventes = pl.read_csv("ventes_magasins.csv", separator=";", decimal_comma=True)
print(ventes.shape)
print(ventes.schema)

# Expressions : chaque transformation est décrite avec pl.col(...)
ventes = ventes.with_columns(
    pl.col("date").str.to_date("%d/%m/%Y"),
    (pl.col("quantite") * pl.col("prix_unitaire")).round(2).alias("ca_recalcule"),
)

# Filtrer, grouper, agréger, trier en une seule chaîne
resume = (
    ventes
    .filter(pl.col("quantite").is_not_null())
    .group_by("magasin", "categorie")
    .agg(
        pl.len().alias("nb_lignes"),
        pl.col("chiffre_affaires").sum().round(2).alias("ca_total"),
        pl.col("prix_unitaire").mean().round(2).alias("prix_moyen"),
    )
    .sort("ca_total", descending=True)
)
print(resume.head(5))

# Mode paresseux (lazy) : polars optimise la requête avant de lire le fichier
requete = (
    pl.scan_csv("ventes_magasins.csv", separator=";", decimal_comma=True)
    .filter(pl.col("magasin") == "Lyon")
    .group_by("categorie")
    .agg(pl.col("chiffre_affaires").sum().round(2).alias("ca_total"))
    .sort("categorie")
)
print(requete.explain())
print(requete.collect())

# Passerelle vers pandas si une autre librairie l'exige (pandas et pyarrow requis)
resume_pandas = resume.to_pandas()
print(type(resume_pandas))
PY,
                'explanations' => [
                    ['title' => 'Lire le fichier', 'explanation' => 'pl.read_csv lit le fichier en mémoire. separator=";" indique le séparateur de colonnes et decimal_comma=True la virgule décimale. Polars lit l’UTF-8 par défaut, ce qui convient aux accents du fichier. shape donne (lignes, colonnes) et schema le type de chaque colonne.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Ajouter ou transformer des colonnes', 'explanation' => 'with_columns reçoit une ou plusieurs expressions et renvoie un nouveau tableau. str.to_date convertit le texte JJ/MM/AAAA en vraie date ; une expression qui garde le nom d’une colonne existante la remplace. alias donne son nom à la nouvelle colonne ca_recalcule. Les valeurs manquantes (null) se propagent : un produit avec une quantité manquante est manquant.', 'line_start' => 8, 'line_end' => 12],
                    ['title' => 'Une chaîne de transformations', 'explanation' => 'Les parenthèses permettent d’écrire une méthode par ligne. filter garde les lignes dont la quantité est renseignée, group_by forme les groupes magasin et catégorie, agg calcule pour chacun le nombre de lignes (pl.len), le chiffre d’affaires total et le prix moyen. sort(…, descending=True) classe du plus grand au plus petit total.', 'line_start' => 14, 'line_end' => 26],
                    ['title' => 'Le mode paresseux', 'explanation' => 'pl.scan_csv ne lit rien : il renvoie un LazyFrame, une requête en attente. Les étapes suivantes s’ajoutent au plan. explain() affiche le plan optimisé, où Polars a poussé le filtre et la sélection des colonnes jusque dans la lecture du fichier. collect() exécute enfin la requête et renvoie un DataFrame. Sur un très gros fichier, cela évite de charger des colonnes et des lignes inutiles.', 'line_start' => 28, 'line_end' => 37],
                    ['title' => 'Revenir à pandas', 'explanation' => 'to_pandas convertit le résultat en DataFrame pandas pour les librairies qui l’exigent ; la conversion passe par Arrow et demande que pandas et pyarrow soient installés. Dans l’autre sens, pl.from_pandas convertit un DataFrame pandas.', 'line_start' => 39, 'line_end' => 41],
                ],
                'parameters' => [
                    ['name' => 'separator', 'role' => 'Caractère qui sépare les colonnes.', 'effect_if_increased' => 'Un mauvais séparateur donne une seule colonne contenant toute la ligne.', 'starting_value' => '";" pour un fichier français'],
                    ['name' => 'decimal_comma', 'role' => 'Interprète la virgule comme séparateur décimal.', 'effect_if_increased' => 'Sans lui, les prix restent du texte.', 'starting_value' => 'True pour un fichier français'],
                    ['name' => 'descending', 'role' => 'Sens du tri.', 'effect_if_increased' => 'False (par défaut) trie du plus petit au plus grand.', 'starting_value' => 'True pour un classement'],
                    ['name' => 'maintain_order (group_by)', 'role' => 'Conserve l’ordre d’apparition des groupes (non utilisé ici, on trie ensuite).', 'effect_if_increased' => 'True rend l’ordre stable mais ralentit un peu l’agrégation.', 'starting_value' => 'False'],
                ],
            ],
            [
                'slug' => 'r-data-table',
                'language' => 'r',
                'libraries' => ['data.table'],
                'executed' => false,
                'target_versions' => ['R 4.5', 'data.table 1.16'],
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(data.table))

# fread devine beaucoup de choses ; on précise le format français
ventes <- fread("ventes_magasins.csv", sep = ";", dec = ",", encoding = "UTF-8")
print(dim(ventes))
str(ventes)

# := ajoute ou modifie des colonnes par référence (sans copie)
ventes[, date := as.IDate(date, format = "%d/%m/%Y")]
ventes[, ca_recalcule := round(quantite * prix_unitaire, 2)]

# DT[i, j, by] : filtrer (i), calculer (j), par groupe (by), puis trier
resume <- ventes[!is.na(quantite),
                 .(nb_lignes = .N,
                   ca_total = round(sum(chiffre_affaires), 2),
                   prix_moyen = round(mean(prix_unitaire, na.rm = TRUE), 2)),
                 by = .(magasin, categorie)][order(-ca_total)]
print(head(resume, 5))

# La requête « Lyon » du mode paresseux de polars, en une ligne
print(ventes[magasin == "Lyon", .(ca_total = round(sum(chiffre_affaires), 2)),
             by = categorie][order(categorie)])
RCODE,
                'explanations' => [
                    ['title' => 'Lire avec fread', 'explanation' => 'fread est le lecteur rapide de data.table : il détecte souvent seul le séparateur, mais préciser sep = ";" et dec = "," évite toute surprise avec un fichier français. Le résultat est un data.table, qui reste aussi un data.frame.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Modifier par référence', 'explanation' => 'L’opérateur := crée ou remplace une colonne directement dans le tableau, sans en faire de copie : c’est l’équivalent de with_columns, mais sans réaffectation. as.IDate convertit le texte en date entière, un format compact propre à data.table.', 'line_start' => 8, 'line_end' => 10],
                    ['title' => 'La syntaxe DT[i, j, by]', 'explanation' => 'Entre crochets, la première position (i) filtre les lignes, la deuxième (j) calcule, la troisième (by) définit les groupes. .() est un raccourci de list() ; .N compte les lignes du groupe. Le second crochet [order(-ca_total)] enchaîne un tri décroissant sur le résultat, comme une méthode chaînée en Polars.', 'line_start' => 12, 'line_end' => 18],
                    ['title' => 'Une requête filtrée et groupée', 'explanation' => 'La même requête que la version paresseuse de Polars tient en une expression : filtrer Lyon, sommer par catégorie, trier. data.table n’a pas de mode paresseux, mais il optimise en interne les cas courants (filtres sur une clé, agrégations par groupe).', 'line_start' => 20, 'line_end' => 22],
                ],
                'parameters' => [
                    ['name' => 'sep', 'role' => 'Séparateur de colonnes.', 'effect_if_increased' => '"auto" (par défaut) laisse fread deviner, ce qui marche souvent mais pas toujours.', 'starting_value' => '";"'],
                    ['name' => 'dec', 'role' => 'Séparateur décimal.', 'effect_if_increased' => 'Avec ".", les prix à virgule restent du texte.', 'starting_value' => '","'],
                    ['name' => 'by', 'role' => 'Colonnes de regroupement.', 'effect_if_increased' => 'Plus de colonnes donnent plus de groupes, chacun plus petit.', 'starting_value' => '.(magasin, categorie)'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'lire-ecrire-formats',
        'title' => 'Lire et écrire d’autres formats : Excel, JSON, Parquet, SQL, API',
        'level' => 'intermediaire',
        'summary' => 'Échanger des données au-delà du CSV : classeurs Excel, fichiers JSON, Parquet, tables d’une base SQL et réponses d’une API web, en Python et en R.',
        'principle' => 'Le CSV est simple, mais il perd les types (tout redevient texte) et ne convient ni aux structures imbriquées ni aux gros volumes. Chaque format répond à un besoin. Excel (.xlsx) est le format des métiers : on lit une feuille précise, en se méfiant des cellules fusionnées et des lignes de titre. JSON représente des données imbriquées (listes, objets) : c’est le langage des API web et de nombreux fichiers de configuration. Parquet est un format binaire en colonnes, compressé, qui conserve les types et permet de ne lire que certaines colonnes : c’est le standard pour stocker de gros tableaux d’analyse. Une base SQL (SQLite, PostgreSQL) stocke des tables que l’on interroge avec des requêtes ; on ne rapatrie que le résultat. Une API web répond à une requête HTTP, le plus souvent en JSON, qu’il faut ensuite mettre en tableau. Python et R ont une fonction de lecture et une d’écriture pour chacun de ces formats.',
        'when_to_use' => [
            'Quand les données arrivent d’un service métier sous forme de classeur Excel.',
            'Pour sauvegarder un tableau préparé de façon compacte et typée (Parquet) entre deux étapes d’un projet.',
            'Pour récupérer des données à jour depuis une base de l’entreprise ou une API publique (météo, open data).',
        ],
        'when_to_avoid' => [
            'Pour transmettre un petit tableau à quelqu’un qui l’ouvrira dans un tableur : un CSV ou un Excel suffit, Parquet ne s’ouvre pas dans Excel.',
            'Pour interroger une API à grande fréquence sans lire ses conditions d’utilisation : respectez les limites de requêtes et les licences.',
            'Pour stocker des mots de passe de base de données dans le code : passez par des variables d’environnement ou un fichier .env non versionné.',
        ],
        'result_reading' => 'Chaque étape affiche une petite vérification. Les dimensions relues depuis Excel doivent être identiques à celles du CSV (180 lignes et 6 colonnes) ; une ligne de plus ou des colonnes nommées « Unnamed » signalent un en-tête mal placé. Le premier enregistrement JSON s’affiche comme un dictionnaire (une liste nommée en R) avec les six champs et les accents lisibles (« Épicerie ») : des séquences comme \u00c9 indiquent que force_ascii n’a pas été désactivé. Le tableau Parquet relu n’a que 2 colonnes, celles demandées. La requête SQL renvoie trois lignes, une par magasin, avec le chiffre d’affaires total : la somme des trois doit égaler celle de la colonne chiffre_affaires du fichier. L’appel à l’API renvoie un tableau d’une ligne par jour de prévision (sept par défaut) avec deux colonnes, time et temperature_2m_max ; les valeurs changent à chaque exécution puisqu’il s’agit de prévisions. Une erreur HTTP 400 signale un paramètre mal écrit, une erreur de délai (timeout) un problème de réseau.',
        'report_sentence' => null,
        'common_errors' => [
            'Lire la mauvaise feuille d’un classeur, ou une feuille qui commence par des lignes de titre : précisez sheet_name et skiprows (range en R).',
            'Écrire un JSON avec les accents échappés ou un encodage autre que UTF-8 : utilisez force_ascii=False en Python ; jsonlite écrit en UTF-8.',
            'Construire une requête SQL en collant du texte saisi par un utilisateur : c’est la porte ouverte à l’injection SQL. Utilisez des paramètres de requête.',
            'Oublier de fermer la connexion à la base (dbDisconnect en R, ou un bloc with en Python).',
            'Appeler une API sans délai maximal (timeout) ni contrôle du code de réponse : le script reste bloqué ou continue avec une page d’erreur.',
        ],
        'program_part' => $partie2,
        'visualization' => null,
        'taxonomies' => ['domaine-langages', 'domaine-bases-donnees', 'objectif-collecter', 'objectif-stocker-requeter', 'etape-charger', 'outil-pandas', 'outil-sql', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-pandas',
                'language' => 'python',
                'libraries' => ['pandas', 'openpyxl', 'pyarrow', 'sqlalchemy', 'requests'],
                'executed' => false,
                'target_versions' => ['Python 3.12', 'pandas 2.2', 'openpyxl 3.1', 'pyarrow 18', 'SQLAlchemy 2.0', 'requests 2.32'],
                'code' => <<<'PY'
import json

import pandas as pd
import requests
from sqlalchemy import create_engine

ventes = pd.read_csv("ventes_magasins.csv", sep=";", decimal=",", encoding="utf-8")

# Excel (moteur openpyxl) : écrire une feuille, puis la relire
ventes.to_excel("ventes.xlsx", sheet_name="ventes", index=False)
excel = pd.read_excel("ventes.xlsx", sheet_name="ventes")
print("Excel :", excel.shape)

# JSON : une liste d'enregistrements, lisible par d'autres programmes
ventes.head(3).to_json("extrait.json", orient="records", force_ascii=False, indent=2)
with open("extrait.json", encoding="utf-8") as f:
    print(json.load(f)[0])

# Parquet (moteur pyarrow) : format en colonnes, compressé, qui garde les types
ventes.to_parquet("ventes.parquet", index=False)
parquet = pd.read_parquet("ventes.parquet", columns=["magasin", "chiffre_affaires"])
print("Parquet :", parquet.shape)

# Base SQL : SQLite ici ; pour PostgreSQL, seule l'URL de connexion change
moteur = create_engine("sqlite:///ventes.db")
ventes.to_sql("ventes", moteur, if_exists="replace", index=False)
requete = "SELECT magasin, SUM(chiffre_affaires) AS ca FROM ventes GROUP BY magasin"
print(pd.read_sql(requete, moteur))

# API web : requête HTTP, réponse JSON transformée en tableau
reponse = requests.get(
    "https://api.open-meteo.com/v1/forecast",
    params={"latitude": 45.76, "longitude": 4.84,
            "daily": "temperature_2m_max", "timezone": "Europe/Paris"},
    timeout=10,
)
reponse.raise_for_status()
meteo = pd.DataFrame(reponse.json()["daily"])
print(meteo.head())
PY,
                'explanations' => [
                    ['title' => 'Les outils et la source', 'explanation' => 'pandas sait lire et écrire tous ces formats, mais s’appuie sur des moteurs à installer à part : openpyxl pour Excel, pyarrow pour Parquet, SQLAlchemy pour les bases de données. requests envoie les requêtes HTTP. On part du fichier des ventes, lu avec les réglages français.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Excel', 'explanation' => 'to_excel écrit le tableau dans la feuille nommée ventes ; index=False évite une colonne de numéros de ligne. read_excel relit une feuille précise. Pour un classeur réel, skiprows saute les lignes de titre et usecols limite les colonnes lues.', 'line_start' => 9, 'line_end' => 12],
                    ['title' => 'JSON', 'explanation' => 'orient="records" produit une liste d’objets, un par ligne, la forme la plus courante dans les API. force_ascii=False garde les accents tels quels, indent=2 rend le fichier lisible. Le module json de la bibliothèque standard relit le fichier en liste de dictionnaires ; on affiche le premier.', 'line_start' => 14, 'line_end' => 17],
                    ['title' => 'Parquet', 'explanation' => 'to_parquet écrit un fichier compressé qui garde les types de chaque colonne : à la relecture, les dates et les nombres n’ont pas à être reconvertis. columns= ne lit que les colonnes utiles, ce qui fait gagner beaucoup de temps sur un gros fichier.', 'line_start' => 19, 'line_end' => 22],
                    ['title' => 'Base SQL', 'explanation' => 'create_engine décrit la connexion par une URL : sqlite:///ventes.db crée un fichier de base local ; pour PostgreSQL, ce serait postgresql+psycopg://utilisateur:mot_de_passe@serveur/base. to_sql écrit le tableau dans une table (if_exists="replace" la recrée). read_sql exécute une requête et renvoie le résultat sous forme de DataFrame : le calcul est fait par la base.', 'line_start' => 24, 'line_end' => 28],
                    ['title' => 'API web', 'explanation' => 'requests.get envoie une requête à l’API Open-Meteo, gratuite et sans clé ; params construit la fin de l’adresse (?latitude=…), ici pour Lyon. timeout=10 abandonne au bout de 10 secondes. raise_for_status lève une erreur si le serveur a répondu par un code d’échec. reponse.json() transforme le texte JSON en dictionnaire, dont la partie daily contient des listes de même longueur, directement convertibles en DataFrame.', 'line_start' => 30, 'line_end' => 39],
                ],
                'parameters' => [
                    ['name' => 'sheet_name', 'role' => 'Feuille Excel à écrire ou à lire.', 'effect_if_increased' => 'None lit toutes les feuilles et renvoie un dictionnaire de DataFrames.', 'starting_value' => 'Le nom de la feuille'],
                    ['name' => 'orient', 'role' => 'Forme du JSON produit.', 'effect_if_increased' => '"columns" produit un objet par colonne, moins pratique pour les autres programmes.', 'starting_value' => '"records"'],
                    ['name' => 'columns (read_parquet)', 'role' => 'Colonnes à lire dans le fichier Parquet.', 'effect_if_increased' => 'Lire toutes les colonnes d’un gros fichier consomme mémoire et temps.', 'starting_value' => 'Les seules colonnes utiles'],
                    ['name' => 'if_exists', 'role' => 'Comportement si la table existe déjà.', 'effect_if_increased' => '"append" ajoute les lignes, "fail" (par défaut) lève une erreur, "replace" écrase la table.', 'starting_value' => '"fail" en production, "replace" pour un essai'],
                    ['name' => 'timeout', 'role' => 'Délai maximal d’attente de la réponse, en secondes.', 'effect_if_increased' => 'Une valeur grande tolère un serveur lent mais peut bloquer longtemps le script.', 'starting_value' => '10'],
                ],
            ],
            [
                'slug' => 'r-readxl-arrow-dbi',
                'language' => 'r',
                'libraries' => ['readxl', 'writexl', 'jsonlite', 'arrow', 'DBI', 'RSQLite', 'httr2'],
                'executed' => false,
                'target_versions' => ['R 4.5', 'readxl 1.4', 'writexl 1.5', 'jsonlite 1.8', 'arrow 18', 'DBI 1.2', 'RSQLite 2.3', 'httr2 1.1'],
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(readxl)
  library(writexl)
  library(jsonlite)
  library(arrow)
  library(DBI)
  library(httr2)
})
ventes <- read.csv2("ventes_magasins.csv", encoding = "UTF-8")

# Excel : writexl écrit, readxl lit
write_xlsx(list(ventes = ventes), "ventes.xlsx")
excel <- read_excel("ventes.xlsx", sheet = "ventes")
print(dim(excel))

# JSON
write_json(head(ventes, 3), "extrait.json", pretty = TRUE, auto_unbox = TRUE)
extrait <- fromJSON("extrait.json")
print(extrait[1, ])

# Parquet
write_parquet(ventes, "ventes.parquet")
parquet <- read_parquet("ventes.parquet", col_select = c("magasin", "chiffre_affaires"))
print(dim(parquet))

# Base SQL : SQLite ici ; pour PostgreSQL, RPostgres::Postgres() et ses paramètres
con <- dbConnect(RSQLite::SQLite(), "ventes.db")
dbWriteTable(con, "ventes", ventes, overwrite = TRUE)
print(dbGetQuery(con, "SELECT magasin, SUM(chiffre_affaires) AS ca FROM ventes GROUP BY magasin"))
dbDisconnect(con)

# API web avec httr2
reponse <- request("https://api.open-meteo.com/v1/forecast") |>
  req_url_query(latitude = 45.76, longitude = 4.84,
                daily = "temperature_2m_max", timezone = "Europe/Paris") |>
  req_timeout(10) |>
  req_perform()
meteo <- as.data.frame(resp_body_json(reponse, simplifyVector = TRUE)$daily)
print(head(meteo))
RCODE,
                'explanations' => [
                    ['title' => 'Un package par format', 'explanation' => 'readxl lit les classeurs (sans écrire), writexl les écrit, jsonlite gère le JSON, arrow le Parquet, DBI fournit une interface commune à toutes les bases de données et httr2 envoie les requêtes HTTP. read.csv2 lit le fichier des ventes au format français.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Excel', 'explanation' => 'write_xlsx reçoit une liste nommée : chaque élément devient une feuille du même nom. read_excel relit la feuille ventes ; pour un classeur réel, range = "A3:F40" lit une plage précise et skip saute des lignes.', 'line_start' => 11, 'line_end' => 14],
                    ['title' => 'JSON', 'explanation' => 'write_json écrit les trois premières lignes : pretty = TRUE met en forme, auto_unbox = TRUE écrit les valeurs seules sans crochets autour. fromJSON relit le fichier et, comme il s’agit d’une liste d’enregistrements de même structure, le simplifie en data.frame.', 'line_start' => 16, 'line_end' => 19],
                    ['title' => 'Parquet', 'explanation' => 'write_parquet et read_parquet viennent du package arrow. col_select ne lit que les colonnes demandées. Le fichier produit est lisible par pandas, Polars, Spark ou DuckDB : c’est un bon format d’échange entre Python et R.', 'line_start' => 21, 'line_end' => 24],
                    ['title' => 'Base SQL', 'explanation' => 'dbConnect ouvre la connexion avec un pilote : RSQLite pour un fichier SQLite, RPostgres pour PostgreSQL (avec host, dbname, user, password). dbWriteTable écrit le data.frame dans une table, dbGetQuery exécute une requête et renvoie un data.frame, dbDisconnect ferme la connexion.', 'line_start' => 26, 'line_end' => 30],
                    ['title' => 'API web', 'explanation' => 'httr2 construit la requête étape par étape avec le pipe : adresse, paramètres (req_url_query), délai maximal (req_timeout), puis envoi (req_perform), qui lève une erreur si le serveur répond par un code d’échec. resp_body_json lit la réponse ; simplifyVector = TRUE transforme les listes en vecteurs, et la partie daily devient un data.frame.', 'line_start' => 32, 'line_end' => 39],
                ],
                'parameters' => [
                    ['name' => 'sheet', 'role' => 'Feuille Excel à lire, par nom ou par numéro.', 'effect_if_increased' => 'Un numéro dépend de l’ordre des feuilles, qui peut changer : préférez le nom.', 'starting_value' => '"ventes"'],
                    ['name' => 'auto_unbox', 'role' => 'Écrit les vecteurs de longueur 1 comme des valeurs simples.', 'effect_if_increased' => 'FALSE entoure chaque valeur de crochets ["Lyon"], ce que certains programmes ne lisent pas bien.', 'starting_value' => 'TRUE'],
                    ['name' => 'col_select', 'role' => 'Colonnes à lire dans le fichier Parquet.', 'effect_if_increased' => 'Sans lui, tout le fichier est lu.', 'starting_value' => 'Les seules colonnes utiles'],
                    ['name' => 'overwrite', 'role' => 'Remplace la table si elle existe.', 'effect_if_increased' => 'append = TRUE ajoute les lignes au lieu d’écraser.', 'starting_value' => 'TRUE pour un essai'],
                    ['name' => 'req_timeout', 'role' => 'Délai maximal de la requête, en secondes.', 'effect_if_increased' => 'Une valeur grande tolère un serveur lent mais peut bloquer le script.', 'starting_value' => '10'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'scripts-propres-fonctions',
        'title' => 'Scripts propres et fonctions réutilisables',
        'level' => 'intermediaire',
        'summary' => 'Organiser un projet en dossiers, écrire des fonctions documentées (docstrings, type hints, roxygen) et les réutiliser depuis un script principal, en Python et en R.',
        'principle' => 'Un notebook de 300 cellules ou un script de 800 lignes sans fonctions devient vite impossible à relire, à corriger et à réutiliser. On organise donc le projet en dossiers : data/ pour les données (raw pour les brutes, processed pour les préparées), src/ ou R/ pour les fonctions, notebooks/ pour l’exploration, resultats/ pour les sorties. Chaque tâche répétée devient une fonction courte, qui fait une seule chose, porte un nom explicite (un verbe : lire_ventes, resumer_par_groupe) et reçoit ce dont elle a besoin en paramètres plutôt que de dépendre de variables globales. Sa documentation dit ce qu’elle attend et ce qu’elle renvoie : docstring en Python, commentaires roxygen (#\') en R. En Python, les annotations de type (type hints) comme chemin: str | Path -> pd.DataFrame précisent les types attendus ; Python ne les vérifie pas à l’exécution, mais l’éditeur et des outils comme mypy s’en servent pour signaler les erreurs. Le script principal ne fait plus qu’enchaîner les appels de fonctions.',
        'when_to_use' => [
            'Dès que vous copiez-collez un bloc de code pour la deuxième fois : faites-en une fonction.',
            'Quand un projet dépasse quelques dizaines de lignes ou doit être repris par quelqu’un d’autre.',
            'Pour préparer le passage d’une exploration en notebook à un traitement automatisé.',
        ],
        'when_to_avoid' => [
            'Pour une exploration rapide et jetable : un notebook linéaire suffit, à condition de ne pas le faire durer.',
            'Ne découpez pas à l’excès : une fonction de deux lignes appelée une seule fois complique la lecture au lieu de la simplifier.',
            'Évitez d’écrire un package complet (setup, tests, publication) tant que le code ne sert qu’à un projet.',
        ],
        'result_reading' => 'Lancé depuis la racine du projet (python src/preparation.py ou Rscript analyse.R), le programme affiche un tableau de trois lignes, une par catégorie (Boissons, Épicerie, Hygiène), avec le chiffre d’affaires total et la quantité moyenne arrondis à deux décimales. Les trois totaux additionnés doivent donner le chiffre d’affaires total du fichier. Si vous appelez resumer_par_groupe avec une colonne qui n’existe pas, vous devez obtenir un message clair « Colonne inconnue : … » plutôt qu’une erreur obscure de pandas ou de R. Une erreur « No such file » ou « cannot open file » au moment de source() ou de la lecture signifie que le script n’a pas été lancé depuis le bon dossier. Dans l’éditeur, survoler lire_ventes doit afficher la docstring ou la documentation : c’est le signe qu’elle est bien écrite.',
        'report_sentence' => null,
        'common_errors' => [
            'Utiliser dans une fonction une variable définie ailleurs dans le script (variable globale) : la fonction marche par hasard et casse dès qu’on la déplace.',
            'Écrire des chemins absolus (C:/Users/…) dans les fonctions : passez le chemin en paramètre.',
            'Oublier if __name__ == "__main__" : le code principal s’exécute alors à chaque import du module.',
            'Écrire une docstring qui répète le nom de la fonction sans dire ce qu’elle attend ni ce qu’elle renvoie.',
            'Modifier les données brutes sur place : gardez data/raw intact et écrivez les fichiers préparés ailleurs.',
        ],
        'program_part' => $partie2,
        'visualization' => null,
        'taxonomies' => ['domaine-langages', 'objectif-industrialiser', 'etape-preparer', 'outil-pandas', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-module',
                'language' => 'python',
                'libraries' => ['pandas', 'pathlib'],
                'executed' => false,
                'target_versions' => ['Python 3.12', 'pandas 2.2'],
                'code' => <<<'PY'
"""Fonctions de préparation des ventes (fichier src/preparation.py)."""

from pathlib import Path

import pandas as pd


def lire_ventes(chemin: str | Path) -> pd.DataFrame:
    """Lit le fichier des ventes au format français.

    Args:
        chemin: chemin du fichier CSV (séparateur ;, décimale virgule).

    Returns:
        Un DataFrame dont la colonne date est convertie en datetime.
    """
    ventes = pd.read_csv(chemin, sep=";", decimal=",", encoding="utf-8")
    ventes["date"] = pd.to_datetime(ventes["date"], format="%d/%m/%Y")
    return ventes


def resumer_par_groupe(ventes: pd.DataFrame, groupe: str = "magasin",
                       arrondi: int = 2) -> pd.DataFrame:
    """Calcule le chiffre d'affaires total et la quantité moyenne par groupe."""
    if groupe not in ventes.columns:
        raise ValueError(f"Colonne inconnue : {groupe}")
    resume = ventes.groupby(groupe).agg(
        ca_total=("chiffre_affaires", "sum"),
        quantite_moyenne=("quantite", "mean"),
    )
    return resume.round(arrondi)


def main() -> None:
    racine = Path(__file__).resolve().parents[1]      # dossier du projet
    ventes = lire_ventes(racine / "data" / "ventes_magasins.csv")
    print(resumer_par_groupe(ventes, groupe="categorie"))


if __name__ == "__main__":
    main()
PY,
                'explanations' => [
                    ['title' => 'Un module documenté', 'explanation' => 'La première chaîne du fichier est la docstring du module : elle dit à quoi sert le fichier. Les imports suivent l’ordre habituel : bibliothèque standard (pathlib), une ligne vide, puis librairies externes (pandas). Path manipule les chemins de façon portable entre Windows, macOS et Linux.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Une fonction de lecture', 'explanation' => 'Les annotations chemin: str | Path et -> pd.DataFrame indiquent le type attendu en entrée et le type renvoyé. La docstring, au format Google (Args, Returns), est affichée par help(lire_ventes) et par l’éditeur. Le corps regroupe en un seul endroit les réglages de lecture du fichier : si le format change, on ne corrige qu’ici.', 'line_start' => 8, 'line_end' => 19],
                    ['title' => 'Une fonction paramétrable et prudente', 'explanation' => 'groupe et arrondi ont des valeurs par défaut, ce qui rend l’appel court dans le cas courant. La fonction vérifie son entrée et lève une ValueError au message explicite si la colonne n’existe pas. agg avec des paires (colonne, fonction) nomme directement les colonnes du résultat.', 'line_start' => 22, 'line_end' => 31],
                    ['title' => 'Le programme principal', 'explanation' => 'main enchaîne les appels. Path(__file__).resolve().parents[1] remonte du fichier src/preparation.py au dossier du projet : le chemin des données ne dépend donc plus du dossier depuis lequel on lance le script.', 'line_start' => 34, 'line_end' => 37],
                    ['title' => 'Importable ou exécutable', 'explanation' => 'Le test if __name__ == "__main__" n’est vrai que si le fichier est lancé directement (python src/preparation.py). Quand un notebook fait from src.preparation import lire_ventes, main ne s’exécute pas : on récupère seulement les fonctions.', 'line_start' => 40, 'line_end' => 41],
                ],
                'parameters' => [
                    ['name' => 'groupe', 'role' => 'Colonne de regroupement du résumé.', 'effect_if_increased' => 'Une colonne aux nombreuses modalités donne un tableau long et des groupes plus petits.', 'starting_value' => '"magasin"'],
                    ['name' => 'arrondi', 'role' => 'Nombre de décimales du résultat.', 'effect_if_increased' => 'Plus de décimales donnent une précision illusoire dans un tableau de synthèse.', 'starting_value' => '2'],
                    ['name' => 'parents[1]', 'role' => 'Nombre de dossiers à remonter depuis le fichier.', 'effect_if_increased' => 'parents[2] remonterait un niveau de plus, au-dessus du projet.', 'starting_value' => '1 pour un fichier placé dans src/'],
                ],
            ],
            [
                'slug' => 'r-source-roxygen',
                'language' => 'r',
                'libraries' => ['base'],
                'executed' => false,
                'target_versions' => ['R 4.5'],
                'code' => <<<'RCODE'
# Fichier R/preparation.R : les fonctions du projet

#' Lire le fichier des ventes au format français
#'
#' @param chemin Chemin du fichier CSV (séparateur ;, décimale virgule).
#' @return Un data.frame dont la colonne date est de classe Date.
lire_ventes <- function(chemin) {
  stopifnot(file.exists(chemin))
  ventes <- read.csv2(chemin, encoding = "UTF-8")
  ventes$date <- as.Date(ventes$date, format = "%d/%m/%Y")
  ventes
}

#' Résumer le chiffre d'affaires par groupe
#'
#' @param ventes Le data.frame renvoyé par lire_ventes().
#' @param groupe Nom de la colonne de regroupement.
#' @param arrondi Nombre de décimales.
#' @return Un data.frame avec une ligne par modalité du groupe.
resumer_par_groupe <- function(ventes, groupe = "magasin", arrondi = 2) {
  if (!groupe %in% names(ventes)) stop("Colonne inconnue : ", groupe)
  ca <- tapply(ventes$chiffre_affaires, ventes[[groupe]], sum, na.rm = TRUE)
  qte <- tapply(ventes$quantite, ventes[[groupe]], mean, na.rm = TRUE)
  data.frame(groupe = names(ca), ca_total = round(as.numeric(ca), arrondi),
             quantite_moyenne = round(as.numeric(qte), arrondi))
}

# Fichier analyse.R (script principal, lancé depuis la racine du projet)
source("R/preparation.R", encoding = "UTF-8")
ventes <- lire_ventes("data/ventes_magasins.csv")
print(resumer_par_groupe(ventes, groupe = "categorie"))
RCODE,
                'explanations' => [
                    ['title' => 'Documenter avec roxygen', 'explanation' => 'Les lignes qui commencent par #\' sont des commentaires roxygen : un titre, puis @param pour chaque argument et @return pour la valeur renvoyée. Dans un simple projet, ils servent de documentation lisible ; si le code devient un package, roxygen2 les transforme en pages d’aide.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Une fonction de lecture', 'explanation' => 'stopifnot arrête la fonction avec un message si la condition est fausse : ici, si le fichier n’existe pas. Les réglages de lecture et la conversion de la date sont regroupés en un seul endroit. La dernière expression (ventes) est la valeur renvoyée.', 'line_start' => 7, 'line_end' => 12],
                    ['title' => 'Documenter la seconde fonction', 'explanation' => 'Même structure de documentation : chaque paramètre est décrit, y compris ceux qui ont une valeur par défaut.', 'line_start' => 14, 'line_end' => 19],
                    ['title' => 'Une fonction qui contrôle son entrée', 'explanation' => 'stop interrompt avec un message explicite si la colonne demandée n’existe pas. ventes[[groupe]] extrait une colonne dont le nom est contenu dans une variable. tapply applique sum puis mean par modalité ; na.rm = TRUE ignore les valeurs manquantes. Le résultat est assemblé dans un data.frame.', 'line_start' => 20, 'line_end' => 26],
                    ['title' => 'Le script principal', 'explanation' => 'source() exécute le fichier de fonctions, qui deviennent disponibles dans la session ; encoding = "UTF-8" protège les accents des commentaires. Le script principal se réduit alors à trois lignes lisibles. Dans un projet RStudio (.Rproj), le dossier de travail est la racine du projet, ce qui rend les chemins relatifs fiables.', 'line_start' => 28, 'line_end' => 31],
                ],
                'parameters' => [
                    ['name' => 'groupe', 'role' => 'Colonne de regroupement.', 'effect_if_increased' => 'Une colonne aux nombreuses modalités donne un tableau long.', 'starting_value' => '"magasin"'],
                    ['name' => 'arrondi', 'role' => 'Nombre de décimales affichées.', 'effect_if_increased' => 'Plus de décimales alourdissent le tableau sans information utile.', 'starting_value' => '2'],
                    ['name' => 'na.rm', 'role' => 'Ignore les valeurs manquantes dans sum et mean.', 'effect_if_increased' => 'FALSE renvoie NA pour tout groupe qui contient une valeur manquante.', 'starting_value' => 'TRUE'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'data-table-r',
        'title' => 'data.table : manipuler très vite de gros tableaux en R',
        'level' => 'intermediaire',
        'summary' => 'Filtrer, agréger, joindre et modifier par référence de gros tableaux avec la syntaxe DT[i, j, by] de data.table, et comparer avec Polars en Python.',
        'principle' => 'data.table est un package R qui étend le data.frame pour le rendre beaucoup plus rapide et économe en mémoire. Toute opération s’écrit entre crochets avec trois positions : DT[i, j, by]. i choisit les lignes (un filtre), j dit quoi calculer ou quelles colonnes garder, by indique les groupes. On peut enchaîner plusieurs crochets à la suite. Deux idées font sa vitesse. D’abord, l’opérateur := modifie une colonne par référence, c’est-à-dire directement dans le tableau, sans recopier les millions de lignes comme le fait R d’ordinaire. Ensuite, une clé (setkey) trie physiquement le tableau, ce qui rend les recherches et les jointures très rapides. fread et fwrite lisent et écrivent les CSV en utilisant plusieurs cœurs. Le revers de la modification par référence est qu’une copie faite avec <- n’est pas une vraie copie : il faut copy() pour garder un original intact. En Python, Polars offre des performances comparables avec une syntaxe par expressions.',
        'when_to_use' => [
            'Pour des tableaux de plusieurs millions de lignes, où dplyr ou le R de base deviennent lents.',
            'Pour lire ou écrire très vite de gros CSV (fread, fwrite), même si le reste du travail se fait avec d’autres outils.',
            'Pour des agrégations et des jointures répétées sur une même clé (identifiant client, date).',
        ],
        'when_to_avoid' => [
            'Pour un public qui connaît le tidyverse : la syntaxe compacte de data.table est moins lisible pour lui. Le package dtplyr permet d’écrire du dplyr exécuté par data.table.',
            'Pour un petit tableau : le gain de vitesse est imperceptible.',
            'Quand vous passez le tableau à une fonction qui le modifie avec := sans le savoir : l’objet d’origine est changé aussi. Prévoyez copy().',
        ],
        'result_reading' => 'Le tableau compte 20 640 lignes et 9 colonnes. Le comptage suivant donne le nombre de quartiers dont le revenu médian dépasse 8 (soit plus de 80 000 dollars) : quelques centaines, une petite minorité. Le tableau par tranche a quatre lignes, de faible à eleve ; la valeur moyenne des logements doit croître nettement d’une tranche à l’autre, et la colonne nb montre que les tranches extrêmes sont les moins peuplées. Le tableau des médianes donne, pour chaque tranche, le nombre médian de pièces, de chambres et d’occupants : les pièces augmentent avec le revenu. Les trois lignes de contrôle montrent pour chaque quartier sa valeur, la moyenne de sa tranche et l’écart entre les deux ; un écart manquant (NA) signalerait une tranche non retrouvée par la jointure. Après setkey, logements[.("eleve"), .N] renvoie le même effectif que la ligne eleve du tableau par tranche. En Python, Polars doit produire exactement les mêmes effectifs et moyennes.',
        'report_sentence' => null,
        'common_errors' => [
            'Croire que copie <- DT crée une copie indépendante : après copie[, x := 0], DT est modifié aussi. Utilisez copy(DT).',
            'Oublier la virgule dans DT[, .N] ou DT[x > 0, ] : DT[.N] serait interprété comme un numéro de ligne.',
            'Écrire DT[, mean(x), by = g] sans nommer le résultat : la colonne s’appelle V1. Utilisez .(moyenne = mean(x)).',
            'Ne pas voir que := ne renvoie rien d’affichable : DT[, x := 1] ne montre pas le tableau, c’est normal.',
            'Mélanger dplyr et data.table sans le savoir : certaines fonctions dplyr renvoient un tibble ou un data.frame et la syntaxe [i, j, by] ne fonctionne plus.',
        ],
        'program_part' => $partie2,
        'visualization' => null,
        'taxonomies' => ['domaine-langages', 'domaine-big-data', 'objectif-manipuler', 'etape-preparer', 'outil-data-table', 'outil-polars'],
        'variants' => [
            [
                'slug' => 'r-data-table',
                'language' => 'r',
                'libraries' => ['data.table'],
                'executed' => false,
                'target_versions' => ['R 4.5', 'data.table 1.16'],
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(data.table))

logements <- fread("logements_californie.csv")
print(dim(logements))

# DT[i, j, by] : lignes, calcul, groupes. Ici : combien de quartiers aisés ?
print(logements[revenu_median > 8, .N])

# := ajoute une colonne par référence, sans copier les 20 640 lignes
logements[, tranche_revenu := cut(revenu_median, breaks = c(0, 2, 4, 6, Inf),
                                  labels = c("faible", "moyen", "aise", "eleve"))]

# Agréger par groupe, puis trier en enchaînant un second crochet
par_tranche <- logements[, .(nb = .N,
                             valeur_moyenne = round(mean(valeur_mediane), 3),
                             age_moyen = round(mean(age_median_logement), 1)),
                         by = tranche_revenu][order(tranche_revenu)]
print(par_tranche)

# .SD et .SDcols : la même fonction appliquée à plusieurs colonnes
cols <- c("pieces_moyennes", "chambres_moyennes", "occupants_moyens")
print(logements[, lapply(.SD, median), by = tranche_revenu, .SDcols = cols])

# Jointure de mise à jour : ajouter à chaque ligne la moyenne de sa tranche
logements[par_tranche, valeur_moyenne := i.valeur_moyenne, on = "tranche_revenu"]
logements[, ecart := round(valeur_mediane - valeur_moyenne, 3)]
print(logements[1:3, .(tranche_revenu, valeur_mediane, valeur_moyenne, ecart)])

# Clé : tri physique et recherche rapide par valeur
setkey(logements, tranche_revenu)
print(logements[.("eleve"), .N])

# Écriture rapide, et copie explicite si l'on veut garder l'original intact
fwrite(par_tranche, "par_tranche.csv")
sauvegarde <- copy(logements)
RCODE,
                'explanations' => [
                    ['title' => 'Lire avec fread', 'explanation' => 'fread lit le CSV en détectant seul le séparateur, l’en-tête et les types, en utilisant plusieurs cœurs. Le résultat est un data.table. dim confirme le nombre de lignes et de colonnes.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Filtrer, compter, ajouter une colonne', 'explanation' => 'Dans logements[revenu_median > 8, .N], la position i filtre et .N, en position j, compte les lignes restantes. À l’intérieur des crochets, les noms de colonnes s’écrivent directement, sans logements$. La ligne suivante crée tranche_revenu par référence avec :=, en découpant le revenu en quatre classes avec cut.', 'line_start' => 6, 'line_end' => 11],
                    ['title' => 'Agréger par groupe', 'explanation' => '.( … ) liste les calculs à faire pour chaque groupe défini par by : effectif, valeur moyenne, âge moyen. Le second crochet [order(tranche_revenu)] trie le résultat dans l’ordre des niveaux du facteur.', 'line_start' => 13, 'line_end' => 18],
                    ['title' => 'Appliquer une fonction à plusieurs colonnes', 'explanation' => '.SD (Subset of Data) désigne, dans chaque groupe, le sous-tableau des colonnes listées dans .SDcols. lapply(.SD, median) calcule la médiane de chacune : on obtient une ligne par tranche et une colonne par variable.', 'line_start' => 20, 'line_end' => 22],
                    ['title' => 'Joindre par référence', 'explanation' => 'logements[par_tranche, …, on = "tranche_revenu"] joint les deux tableaux sur la tranche. Le préfixe i. désigne une colonne du tableau placé en position i (par_tranche) ; := l’ajoute à logements sans créer de nouveau tableau. On calcule ensuite l’écart de chaque quartier à la moyenne de sa tranche et on affiche trois lignes de contrôle.', 'line_start' => 24, 'line_end' => 27],
                    ['title' => 'Clé, écriture et copie', 'explanation' => 'setkey trie le tableau par tranche et marque cette colonne comme clé. logements[.("eleve"), .N] cherche alors les lignes de la tranche eleve par recherche binaire, très rapide sur de gros volumes. fwrite écrit le CSV en parallèle. copy crée une vraie copie indépendante, que les modifications par référence ultérieures ne toucheront pas.', 'line_start' => 29, 'line_end' => 35],
                ],
                'parameters' => [
                    ['name' => 'breaks', 'role' => 'Bornes des classes de revenu pour cut.', 'effect_if_increased' => 'Plus de bornes donnent des classes plus fines mais moins peuplées.', 'starting_value' => 'c(0, 2, 4, 6, Inf)'],
                    ['name' => 'by', 'role' => 'Colonne(s) de regroupement.', 'effect_if_increased' => 'Plusieurs colonnes, .(a, b), créent un groupe par combinaison.', 'starting_value' => 'tranche_revenu'],
                    ['name' => '.SDcols', 'role' => 'Colonnes incluses dans .SD.', 'effect_if_increased' => 'Sans lui, .SD contient toutes les colonnes sauf celles du by, et median échoue sur les colonnes non numériques.', 'starting_value' => 'Les colonnes numériques visées'],
                    ['name' => 'on', 'role' => 'Colonne(s) de jointure.', 'effect_if_increased' => 'Une mauvaise colonne donne des NA partout dans valeur_moyenne.', 'starting_value' => '"tranche_revenu"'],
                ],
            ],
            [
                'slug' => 'python-polars',
                'language' => 'python',
                'libraries' => ['polars'],
                'executed' => false,
                'target_versions' => ['Python 3.12', 'polars 1.20'],
                'code' => <<<'PY'
import polars as pl

logements = pl.read_csv("logements_californie.csv")
print(logements.shape)
print(logements.filter(pl.col("revenu_median") > 8).height)

niveaux = ["faible", "moyen", "aise", "eleve"]
logements = logements.with_columns(
    pl.col("revenu_median").cut([2, 4, 6], labels=niveaux)
    .cast(pl.Enum(niveaux)).alias("tranche_revenu")
)

par_tranche = (
    logements.group_by("tranche_revenu")
    .agg(
        pl.len().alias("nb"),
        pl.col("valeur_mediane").mean().round(3).alias("valeur_moyenne"),
        pl.col("age_median_logement").mean().round(1).alias("age_moyen"),
    )
    .sort("tranche_revenu")
)
print(par_tranche)

cols = ["pieces_moyennes", "chambres_moyennes", "occupants_moyens"]
print(logements.group_by("tranche_revenu").agg(pl.col(cols).median()).sort("tranche_revenu"))

logements = (
    logements.join(par_tranche.select("tranche_revenu", "valeur_moyenne"),
                   on="tranche_revenu", how="left")
    .with_columns((pl.col("valeur_mediane") - pl.col("valeur_moyenne")).round(3).alias("ecart"))
)
print(logements.select("tranche_revenu", "valeur_mediane", "valeur_moyenne", "ecart").head(3))

par_tranche.write_csv("par_tranche.csv")
PY,
                'explanations' => [
                    ['title' => 'Lire et compter', 'explanation' => 'pl.read_csv lit le fichier ; shape donne (lignes, colonnes). filter garde les lignes qui vérifient la condition et height compte les lignes restantes : c’est l’équivalent de logements[revenu_median > 8, .N].', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Découper en classes', 'explanation' => 'cut([2, 4, 6]) crée quatre intervalles fermés à droite, comme cut en R, et labels leur donne un nom. Le résultat est catégoriel ; cast(pl.Enum(niveaux)) fixe l’ordre des niveaux, pour que le tri suive faible, moyen, aise, eleve et non l’ordre alphabétique.', 'line_start' => 7, 'line_end' => 11],
                    ['title' => 'Agréger et trier', 'explanation' => 'group_by puis agg calcule, pour chaque tranche, l’effectif et les moyennes, qu’alias nomme. sort("tranche_revenu") trie selon l’ordre de l’Enum.', 'line_start' => 13, 'line_end' => 22],
                    ['title' => 'Plusieurs colonnes à la fois', 'explanation' => 'pl.col(cols) sélectionne plusieurs colonnes d’un coup et .median() s’applique à chacune : c’est l’équivalent de lapply(.SD, median) avec .SDcols.', 'line_start' => 24, 'line_end' => 25],
                    ['title' => 'Joindre et calculer l’écart', 'explanation' => 'join ajoute la colonne valeur_moyenne à chaque ligne selon sa tranche ; how="left" garde toutes les lignes de logements. Polars ne modifie jamais un tableau en place : on réaffecte le résultat, là où data.table utilise := par référence.', 'line_start' => 27, 'line_end' => 32],
                    ['title' => 'Écrire le résultat', 'explanation' => 'write_csv écrit le tableau par tranche, comme fwrite. Les deux outils sont multicœurs ; sur de très gros fichiers, Polars ajoute le mode paresseux (scan_csv), que data.table n’a pas.', 'line_start' => 34, 'line_end' => 34],
                ],
                'parameters' => [
                    ['name' => 'breaks (cut)', 'role' => 'Bornes intérieures des classes.', 'effect_if_increased' => 'Il faut toujours une étiquette de plus que de bornes.', 'starting_value' => '[2, 4, 6]'],
                    ['name' => 'how', 'role' => 'Type de jointure.', 'effect_if_increased' => '"inner" supprime les lignes sans correspondance ; "left" les garde avec des valeurs manquantes.', 'starting_value' => '"left"'],
                    ['name' => 'pl.Enum', 'role' => 'Type catégoriel à ordre fixé.', 'effect_if_increased' => 'Sans lui, l’ordre de tri des tranches peut être alphabétique ou suivre l’ordre d’apparition.', 'starting_value' => 'La liste des niveaux dans l’ordre voulu'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'importer-donnees-r',
        'title' => 'Importer des données en R : CSV, Excel, SAS, SPSS, bases SQL',
        'level' => 'debutant',
        'summary' => 'Lire en R les formats rencontrés en entreprise et en recherche (CSV français, Excel, SAS, SPSS, Stata, PostgreSQL) avec readr, readxl, haven et DBI, et leurs équivalents Python.',
        'principle' => 'R sait lire presque tous les formats grâce à quelques packages spécialisés, chacun renvoyant un tableau (tibble ou data.frame). readr lit les fichiers texte : read_csv2 est réglé pour le format français (point-virgule et virgule décimale) et problems() liste les lignes mal lues. readxl lit les classeurs Excel sans avoir besoin d’Excel : on choisit la feuille et, si besoin, la plage de cellules, ce qui évite les lignes de titre et les notes de bas de tableau. haven lit les fichiers des logiciels statistiques SAS (.sas7bdat), SPSS (.sav) et Stata (.dta) ; ces fichiers portent souvent des étiquettes (1 = « Homme », 2 = « Femme ») qu’on convertit en facteurs avec as_factor. DBI offre une interface unique pour toutes les bases de données : on ouvre une connexion avec le pilote adapté (RPostgres, RSQLite, odbc), on envoie une requête SQL, on récupère un data.frame, puis on ferme la connexion. Quel que soit le format, l’import se termine par une vérification des dimensions et des types.',
        'when_to_use' => [
            'Pour reprendre des données d’enquête fournies par un institut au format SAS, SPSS ou Stata.',
            'Pour lire un tableau Excel d’un service métier sans le retoucher à la main.',
            'Pour interroger directement l’entrepôt de données de votre organisation au lieu de demander des exports.',
        ],
        'when_to_avoid' => [
            'Pour un classeur Excel très mis en forme (cellules fusionnées, plusieurs tableaux par feuille) : demandez plutôt un export propre, ou prévoyez un nettoyage dédié.',
            'Pour ramener une table de plusieurs millions de lignes d’une base : filtrez et agrégez en SQL, côté serveur, et ne rapatriez que le résultat.',
            'Pour écrire les identifiants de connexion dans le script : utilisez des variables d’environnement (fichier .Renviron) ou le package keyring.',
        ],
        'result_reading' => 'Les fichiers budget.xlsx, enquete.* et la base entrepot sont des exemples : remplacez-les par les vôtres. problems(ventes) doit renvoyer un tableau vide (0 ligne) ; sinon il indique la ligne, la colonne, ce qui était attendu et ce qui a été trouvé. excel_sheets affiche le nom des feuilles, à recopier exactement dans sheet. Avec range = "A3:F40", le tableau budget a au plus 37 lignes et 6 colonnes, la ligne 3 servant d’en-tête. Les tableaux SAS, SPSS et Stata ont autant de lignes que de répondants ; après as_factor, str montre des colonnes de type Factor avec les libellés (« Homme », « Femme ») au lieu de codes numériques. dbListTables liste les tables accessibles et la requête renvoie une ligne par client breton. La boucle finale affiche les dimensions de chaque tableau : comparez-les avec ce que vous attendiez (nombre de lignes annoncé par le fournisseur, nombre de colonnes du classeur).',
        'report_sentence' => null,
        'common_errors' => [
            'Lire un CSV français avec read_csv au lieu de read_csv2 : tout tient dans une seule colonne.',
            'Lire toute la feuille Excel alors que le tableau commence à la ligne 3 : les noms de colonnes deviennent « ...1 », « ...2 ». Précisez range ou skip.',
            'Garder les codes SPSS numériques (1, 2) et les traiter comme des quantités : convertissez-les en facteurs avec as_factor.',
            'Oublier les codes de valeurs manquantes propres aux logiciels (99, « n.d. », valeurs manquantes définies par l’utilisateur dans SPSS) : déclarez-les avec na ou user_na.',
            'Coller dans la requête SQL une valeur saisie par un utilisateur : utilisez params pour éviter l’injection SQL.',
        ],
        'program_part' => $partie2,
        'visualization' => null,
        'taxonomies' => ['domaine-langages', 'domaine-bases-donnees', 'objectif-collecter', 'etape-charger', 'outil-readr', 'outil-sql', 'outil-pandas'],
        'variants' => [
            [
                'slug' => 'r-readr-haven-dbi',
                'language' => 'r',
                'libraries' => ['readr', 'readxl', 'haven', 'DBI', 'RPostgres'],
                'executed' => false,
                'target_versions' => ['R 4.5', 'readr 2.1', 'readxl 1.4', 'haven 2.5', 'DBI 1.2', 'RPostgres 1.4'],
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(readr)
  library(readxl)
  library(haven)
  library(DBI)
})

# CSV français : read_csv2 règle séparateur ; et décimale ,
ventes <- read_csv2("data/ventes_magasins.csv", show_col_types = FALSE)
print(problems(ventes))                  # lignes mal lues, s'il y en a

# Excel : lister les feuilles, puis lire une plage précise
print(excel_sheets("data/budget.xlsx"))
budget <- read_excel("data/budget.xlsx", sheet = "2025", range = "A3:F40",
                     na = c("", "n.d."))

# SAS, SPSS et Stata avec haven
enquete_sas <- read_sas("data/enquete.sas7bdat")
enquete_spss <- read_sav("data/enquete.sav")
enquete_spss <- as_factor(enquete_spss, levels = "labels")   # étiquettes en facteurs
enquete_dta <- read_dta("data/enquete.dta")

# Base PostgreSQL : identifiants lus dans les variables d'environnement
con <- dbConnect(RPostgres::Postgres(), dbname = "entrepot", host = "localhost",
                 user = Sys.getenv("PG_USER"), password = Sys.getenv("PG_MDP"))
print(dbListTables(con))
clients <- dbGetQuery(con,
  "SELECT id, region, date_inscription FROM clients WHERE region = $1",
  params = list("Bretagne"))
dbDisconnect(con)

# Toujours vérifier ce qui a été lu
for (tableau in list(ventes, budget, enquete_sas, enquete_spss, enquete_dta, clients)) {
  print(dim(tableau))
}
str(enquete_spss[, 1:3])
RCODE,
                'explanations' => [
                    ['title' => 'Charger les packages et lire un CSV', 'explanation' => 'Le bloc suppressPackageStartupMessages charge les quatre packages sans messages. read_csv2 lit un CSV au format français et renvoie un tibble ; show_col_types = FALSE masque le résumé des types. problems() liste les valeurs que readr n’a pas pu convertir dans le type deviné.', 'line_start' => 1, 'line_end' => 10],
                    ['title' => 'Lire un classeur Excel', 'explanation' => 'excel_sheets donne le nom des feuilles. read_excel lit la feuille "2025" ; range = "A3:F40" limite la lecture à cette plage, dont la première ligne fournit les noms de colonnes. na déclare les textes à traiter comme valeurs manquantes : cellule vide et « n.d. ».', 'line_start' => 12, 'line_end' => 15],
                    ['title' => 'Lire SAS, SPSS et Stata', 'explanation' => 'read_sas, read_sav et read_dta lisent les formats natifs des trois logiciels. Les colonnes codées avec des étiquettes arrivent sous le type haven_labelled ; as_factor(…, levels = "labels") les transforme en facteurs R dont les modalités sont les libellés.', 'line_start' => 17, 'line_end' => 21],
                    ['title' => 'Interroger une base PostgreSQL', 'explanation' => 'dbConnect ouvre la connexion avec le pilote RPostgres. Sys.getenv lit l’utilisateur et le mot de passe dans des variables d’environnement, définies par exemple dans le fichier .Renviron, jamais dans le script. dbListTables liste les tables, dbGetQuery exécute la requête : $1 est un paramètre remplacé de façon sûre par la valeur donnée dans params. dbDisconnect libère la connexion.', 'line_start' => 23, 'line_end' => 30],
                    ['title' => 'Vérifier', 'explanation' => 'La boucle affiche les dimensions de chaque tableau importé. str montre le type et les premières valeurs des trois premières colonnes de l’enquête SPSS, pour confirmer que les étiquettes ont bien été converties.', 'line_start' => 32, 'line_end' => 36],
                ],
                'parameters' => [
                    ['name' => 'range', 'role' => 'Plage de cellules Excel à lire.', 'effect_if_increased' => 'Une plage trop courte coupe des lignes ; trop longue, elle ajoute des lignes vides.', 'starting_value' => 'La plage exacte du tableau'],
                    ['name' => 'na', 'role' => 'Valeurs à lire comme manquantes.', 'effect_if_increased' => 'Oublier un code (« n.d. », « - ») transforme toute la colonne en texte.', 'starting_value' => 'c("", "n.d.")'],
                    ['name' => 'levels (as_factor)', 'role' => 'Ce qui sert de modalité au facteur : libellé, valeur ou les deux.', 'effect_if_increased' => '"both" donne « [1] Homme », utile pour garder le code d’origine.', 'starting_value' => '"labels"'],
                    ['name' => 'params', 'role' => 'Valeurs des paramètres de la requête SQL.', 'effect_if_increased' => 'Une liste de plusieurs valeurs correspond à $1, $2, etc.', 'starting_value' => 'list("Bretagne")'],
                ],
            ],
            [
                'slug' => 'python-pandas',
                'language' => 'python',
                'libraries' => ['pandas', 'openpyxl', 'pyreadstat', 'sqlalchemy', 'psycopg'],
                'executed' => false,
                'target_versions' => ['Python 3.12', 'pandas 2.2', 'openpyxl 3.1', 'pyreadstat 1.2', 'SQLAlchemy 2.0', 'psycopg 3.2'],
                'code' => <<<'PY'
import os

import pandas as pd
import pyreadstat
from sqlalchemy import create_engine, text

# CSV français
ventes = pd.read_csv("data/ventes_magasins.csv", sep=";", decimal=",", encoding="utf-8")

# Excel : feuilles disponibles, puis la plage A3:F40 de la feuille "2025"
print(pd.ExcelFile("data/budget.xlsx").sheet_names)
budget = pd.read_excel("data/budget.xlsx", sheet_name="2025", skiprows=2,
                       usecols="A:F", nrows=37, na_values=["n.d."])

# SAS, SPSS (avec les étiquettes) et Stata
enquete_sas = pd.read_sas("data/enquete.sas7bdat", encoding="latin-1")
enquete_spss, meta = pyreadstat.read_sav("data/enquete.sav", apply_value_formats=True)
print(meta.column_names_to_labels)
enquete_dta = pd.read_stata("data/enquete.dta")

# Base PostgreSQL avec SQLAlchemy et une requête paramétrée
url = (f"postgresql+psycopg://{os.environ['PG_USER']}:{os.environ['PG_MDP']}"
       "@localhost/entrepot")
moteur = create_engine(url)
with moteur.connect() as connexion:
    clients = pd.read_sql(
        text("SELECT id, region, date_inscription FROM clients WHERE region = :region"),
        connexion, params={"region": "Bretagne"})

for tableau in [ventes, budget, enquete_sas, enquete_spss, enquete_dta, clients]:
    print(tableau.shape)
PY,
                'explanations' => [
                    ['title' => 'Les outils et le CSV', 'explanation' => 'pandas couvre CSV, Excel, SAS et Stata ; pyreadstat lit SPSS en conservant les métadonnées ; SQLAlchemy gère la connexion aux bases. read_csv avec sep et decimal lit le format français.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Excel', 'explanation' => 'ExcelFile(…).sheet_names liste les feuilles. Pour lire la plage A3:F40, skiprows=2 saute les deux premières lignes, la ligne 3 devient l’en-tête, usecols="A:F" limite les colonnes et nrows=37 lit les lignes 4 à 40. na_values ajoute « n.d. » aux codes de valeur manquante.', 'line_start' => 10, 'line_end' => 13],
                    ['title' => 'SAS, SPSS et Stata', 'explanation' => 'read_sas lit le format SAS ; les anciens fichiers sont souvent encodés en latin-1. pyreadstat.read_sav renvoie le tableau et un objet meta ; apply_value_formats=True remplace les codes par leurs libellés et meta.column_names_to_labels donne l’intitulé complet de chaque question. read_stata convertit aussi les étiquettes Stata en catégories.', 'line_start' => 15, 'line_end' => 19],
                    ['title' => 'PostgreSQL', 'explanation' => 'L’URL de connexion est construite à partir de variables d’environnement lues par os.environ. Le bloc with ferme la connexion automatiquement. text() déclare la requête et :region est un paramètre nommé, rempli de façon sûre par params.', 'line_start' => 21, 'line_end' => 28],
                    ['title' => 'Vérifier', 'explanation' => 'La boucle affiche la forme (lignes, colonnes) de chaque tableau, pour comparer avec ce qui était attendu.', 'line_start' => 30, 'line_end' => 31],
                ],
                'parameters' => [
                    ['name' => 'skiprows / nrows / usecols', 'role' => 'Délimitent la zone lue dans la feuille Excel.', 'effect_if_increased' => 'Un décalage d’une ligne fait prendre une ligne de données pour l’en-tête.', 'starting_value' => '2, 37 et "A:F" pour la plage A3:F40'],
                    ['name' => 'apply_value_formats', 'role' => 'Remplace les codes SPSS par leurs libellés.', 'effect_if_increased' => 'False garde les codes numériques, à convertir ensuite.', 'starting_value' => 'True'],
                    ['name' => 'encoding (read_sas)', 'role' => 'Encodage des textes du fichier SAS.', 'effect_if_increased' => 'Un mauvais choix abîme les accents ou laisse des octets bruts.', 'starting_value' => '"latin-1" pour un ancien fichier'],
                    ['name' => 'params', 'role' => 'Valeurs des paramètres nommés de la requête.', 'effect_if_increased' => 'Chaque :nom de la requête doit avoir sa clé dans le dictionnaire.', 'starting_value' => '{"region": "Bretagne"}'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'shiny-tableau-de-bord',
        'title' => 'Applications Shiny : créer un tableau de bord interactif',
        'level' => 'avance',
        'summary' => 'Construire un tableau de bord interactif avec Shiny en R (interface, serveur, réactivité), puis l’équivalent en Python avec Streamlit.',
        'principle' => 'Shiny transforme un script R en application web, sans écrire de HTML ni de JavaScript. Une application a deux parties. L’interface (ui) décrit la page : des entrées (input), comme une liste déroulante ou un choix de dates, et des emplacements de sortie (output) pour les graphiques et les tableaux. Le serveur (server) contient le code qui calcule ces sorties à partir des entrées. Le cœur de Shiny est la réactivité : chaque sortie sait de quelles entrées elle dépend, et seules les sorties concernées sont recalculées quand l’utilisateur change un réglage. Une expression reactive() calcule une fois un résultat intermédiaire (ici, les ventes filtrées) partagé par plusieurs sorties. En Python, Shiny for Python reprend le même modèle ; Streamlit adopte une logique plus simple : tout le script est réexécuté de haut en bas à chaque interaction, et la mise en cache (st.cache_data) évite de relire les données à chaque fois. Les deux s’exécutent en local pendant le développement, puis se déploient sur un serveur (shinyapps.io, Posit Connect, Streamlit Community Cloud ou un conteneur Docker).',
        'when_to_use' => [
            'Pour laisser des personnes non techniques explorer des résultats elles-mêmes (choisir un magasin, une période).',
            'Pour remplacer un rapport envoyé chaque semaine par une page toujours à jour.',
            'Pour présenter un modèle de façon interactive (simulateur de prix, de risque).',
        ],
        'when_to_avoid' => [
            'Pour un résultat figé lu une seule fois : un rapport Quarto ou R Markdown est plus simple à produire et à archiver.',
            'Pour une application à très fort trafic ou aux exigences de sécurité élevées : il faut alors une équipe et une architecture web dédiées.',
            'Pour des calculs de plusieurs minutes à chaque clic : précalculez les résultats et ne faites que les afficher.',
        ],
        'result_reading' => 'Lancée avec shiny::runApp() (ou le bouton Run App de RStudio), l’application s’ouvre dans le navigateur. Le panneau de gauche propose la liste des trois magasins, trois cases à cocher pour les catégories, toutes cochées au départ, et deux dates qui couvrent par défaut toute la période des données. La zone principale montre une courbe du chiffre d’affaires par date avec une couleur par catégorie, titrée avec le magasin choisi, puis un tableau de trois lignes avec le total par catégorie. Quand vous décochez une catégorie, sa courbe et sa ligne de tableau disparaissent ; si vous décochez tout, les sorties restent vides au lieu d’afficher une erreur, grâce à req(). Côté Python, streamlit run app.py ouvre une page avec un indicateur de chiffre d’affaires total, un graphique en courbes et un tableau. Si l’application affiche une erreur dès le démarrage, regardez la console : c’est presque toujours le fichier de données introuvable, car il doit être dans le dossier de l’application.',
        'report_sentence' => null,
        'common_errors' => [
            'Lire les données à l’intérieur du serveur ou d’une sortie : elles sont relues à chaque connexion ou à chaque clic. Lisez-les une fois en haut du fichier (ou avec st.cache_data).',
            'Recopier le même filtrage dans plusieurs sorties au lieu d’une seule expression reactive().',
            'Appeler selection au lieu de selection() : une expression réactive s’appelle comme une fonction.',
            'Oublier req() ou un contrôle équivalent : l’application affiche des erreurs rouges quand une entrée est vide.',
            'Utiliser un chemin absolu vers les données : l’application ne fonctionne plus une fois déployée.',
        ],
        'program_part' => $partie2,
        'visualization' => null,
        'taxonomies' => ['domaine-visualisation', 'objectif-visualiser', 'etape-deployer', 'outil-shiny', 'outil-ggplot2', 'outil-streamlit', 'outil-pandas'],
        'variants' => [
            [
                'slug' => 'r-shiny',
                'language' => 'r',
                'libraries' => ['shiny', 'ggplot2'],
                'executed' => false,
                'target_versions' => ['R 4.5', 'shiny 1.10', 'ggplot2 3.5'],
                'code' => <<<'RCODE'
library(shiny)
library(ggplot2)

ventes <- read.csv2("ventes_magasins.csv", encoding = "UTF-8")
ventes$date <- as.Date(ventes$date, format = "%d/%m/%Y")

ui <- fluidPage(
  titlePanel("Ventes par magasin"),
  sidebarLayout(
    sidebarPanel(
      selectInput("magasin", "Magasin", choices = sort(unique(ventes$magasin))),
      checkboxGroupInput("categories", "Catégories",
                         choices = sort(unique(ventes$categorie)),
                         selected = unique(ventes$categorie)),
      dateRangeInput("periode", "Période", start = min(ventes$date),
                     end = max(ventes$date), language = "fr", separator = "au")
    ),
    mainPanel(
      plotOutput("courbe"),
      tableOutput("resume")
    )
  )
)

server <- function(input, output, session) {
  selection <- reactive({
    req(input$categories)
    subset(ventes, magasin == input$magasin & categorie %in% input$categories &
             date >= input$periode[1] & date <= input$periode[2])
  })

  output$courbe <- renderPlot({
    ggplot(selection(), aes(date, chiffre_affaires, colour = categorie)) +
      geom_line() +
      labs(x = NULL, y = "Chiffre d'affaires (euros)", colour = "Catégorie",
           title = paste("Magasin :", input$magasin))
  })

  output$resume <- renderTable({
    aggregate(chiffre_affaires ~ categorie, data = selection(), FUN = sum)
  })
}

shinyApp(ui, server)
RCODE,
                'explanations' => [
                    ['title' => 'Préparer les données une seule fois', 'explanation' => 'Le code placé en dehors de ui et server s’exécute une seule fois, au lancement de l’application : c’est là qu’on lit et prépare les données. Le fichier app.R et ventes_magasins.csv doivent être dans le même dossier.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'L’interface', 'explanation' => 'fluidPage crée une page qui s’adapte à la largeur de l’écran. sidebarLayout la partage en un panneau latéral de réglages et un panneau principal. Chaque entrée a un identifiant (« magasin », « categories », « periode ») par lequel le serveur la lira : selectInput pour une liste déroulante, checkboxGroupInput pour plusieurs cases, dateRangeInput pour deux dates. plotOutput et tableOutput réservent la place des sorties « courbe » et « resume ».', 'line_start' => 7, 'line_end' => 23],
                    ['title' => 'Une expression réactive', 'explanation' => 'Le serveur reçoit input (les valeurs choisies) et output (les sorties à remplir). reactive() filtre les ventes selon le magasin, les catégories et la période ; Shiny note que ce calcul dépend de ces trois entrées et ne le refait que si l’une d’elles change. req() interrompt calmement le calcul si aucune catégorie n’est cochée.', 'line_start' => 25, 'line_end' => 30],
                    ['title' => 'Le graphique', 'explanation' => 'renderPlot produit la sortie « courbe ». Il appelle selection(), avec des parenthèses, pour obtenir les données filtrées, puis trace une courbe par catégorie. Le titre reprend le magasin choisi : le graphique se met à jour dès que l’entrée change.', 'line_start' => 32, 'line_end' => 37],
                    ['title' => 'Le tableau de synthèse', 'explanation' => 'renderTable remplit la sortie « resume ». aggregate somme le chiffre d’affaires par catégorie sur la même sélection, calculée une seule fois et partagée avec le graphique.', 'line_start' => 39, 'line_end' => 42],
                    ['title' => 'Lancer l’application', 'explanation' => 'shinyApp assemble l’interface et le serveur. Dans RStudio, le bouton Run App lance l’application ; en ligne de commande, Rscript -e "shiny::runApp()" depuis le dossier de l’application.', 'line_start' => 44, 'line_end' => 44],
                ],
                'parameters' => [
                    ['name' => 'choices', 'role' => 'Valeurs proposées par une entrée.', 'effect_if_increased' => 'Une liste très longue devient pénible : selectizeInput permet alors de chercher en tapant.', 'starting_value' => 'Les modalités présentes dans les données'],
                    ['name' => 'selected', 'role' => 'Valeurs cochées au démarrage.', 'effect_if_increased' => 'Tout cocher montre la vue d’ensemble ; ne rien cocher affiche une page vide au départ.', 'starting_value' => 'Toutes les catégories'],
                    ['name' => 'start / end', 'role' => 'Période proposée au démarrage.', 'effect_if_increased' => 'Une période plus courte rend le graphique plus lisible sur de longues séries.', 'starting_value' => 'Toute la période des données'],
                    ['name' => 'req()', 'role' => 'Interrompt un calcul tant qu’une entrée est vide.', 'effect_if_increased' => 'Sans lui, des messages d’erreur apparaissent à la place des sorties.', 'starting_value' => 'Sur chaque entrée qui peut être vide'],
                ],
            ],
            [
                'slug' => 'python-streamlit',
                'language' => 'python',
                'libraries' => ['pandas', 'streamlit'],
                'executed' => false,
                'target_versions' => ['Python 3.12', 'pandas 2.2', 'streamlit 1.41'],
                'code' => <<<'PY'
import pandas as pd
import streamlit as st

st.set_page_config(page_title="Ventes par magasin", layout="wide")


@st.cache_data
def charger() -> pd.DataFrame:
    ventes = pd.read_csv("ventes_magasins.csv", sep=";", decimal=",", encoding="utf-8")
    ventes["date"] = pd.to_datetime(ventes["date"], format="%d/%m/%Y")
    return ventes


ventes = charger()
st.title("Ventes par magasin")

with st.sidebar:
    magasin = st.selectbox("Magasin", sorted(ventes["magasin"].unique()))
    toutes = sorted(ventes["categorie"].unique())
    categories = st.multiselect("Catégories", toutes, default=toutes)
    periode = st.date_input("Période", value=(ventes["date"].min().date(), ventes["date"].max().date()))

if len(periode) != 2 or not categories:
    st.info("Choisissez au moins une catégorie et une période complète.")
    st.stop()

debut, fin = pd.Timestamp(periode[0]), pd.Timestamp(periode[1])
selection = ventes[(ventes["magasin"] == magasin)
                   & ventes["categorie"].isin(categories)
                   & ventes["date"].between(debut, fin)]

st.metric("Chiffre d'affaires total", f"{selection['chiffre_affaires'].sum():,.0f} €")
courbe = selection.pivot_table(index="date", columns="categorie",
                               values="chiffre_affaires", aggfunc="sum")
st.line_chart(courbe)
st.dataframe(selection.groupby("categorie")["chiffre_affaires"].sum().round(2))
PY,
                'explanations' => [
                    ['title' => 'Configurer la page', 'explanation' => 'Une application Streamlit est un simple script Python, lancé avec streamlit run app.py. set_page_config doit être le premier appel Streamlit : il fixe le titre de l’onglet et une mise en page large.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Charger les données avec un cache', 'explanation' => 'Streamlit réexécute tout le script à chaque interaction. Le décorateur @st.cache_data garde en mémoire le résultat de charger() : le fichier n’est lu qu’une fois, puis la copie en cache est réutilisée. st.title affiche le titre de la page.', 'line_start' => 7, 'line_end' => 15],
                    ['title' => 'Les entrées dans la barre latérale', 'explanation' => 'Tout ce qui est créé dans le bloc with st.sidebar apparaît dans le panneau de gauche. Chaque widget renvoie directement la valeur choisie : selectbox un magasin, multiselect une liste de catégories, date_input un couple de dates quand on lui donne un couple en valeur initiale.', 'line_start' => 17, 'line_end' => 21],
                    ['title' => 'Contrôler puis filtrer', 'explanation' => 'Pendant la sélection d’une période, date_input ne renvoie parfois qu’une date ; si c’est le cas, ou si aucune catégorie n’est choisie, st.stop() arrête le script après un message, comme req() en Shiny. Le filtrage combine trois conditions avec & ; between garde les dates comprises entre début et fin.', 'line_start' => 23, 'line_end' => 30],
                    ['title' => 'Les sorties', 'explanation' => 'st.metric affiche un indicateur chiffré mis en forme. pivot_table met une catégorie par colonne et une date par ligne, la forme attendue par st.line_chart qui trace une courbe par colonne. st.dataframe affiche le total par catégorie dans un tableau triable.', 'line_start' => 32, 'line_end' => 36],
                ],
                'parameters' => [
                    ['name' => 'layout', 'role' => 'Largeur de la page.', 'effect_if_increased' => '"centered" (par défaut) donne une colonne étroite, plus lisible pour du texte.', 'starting_value' => '"wide" pour un tableau de bord'],
                    ['name' => 'default (multiselect)', 'role' => 'Catégories sélectionnées au démarrage.', 'effect_if_increased' => 'Une liste vide affiche le message d’information au premier chargement.', 'starting_value' => 'Toutes les catégories'],
                    ['name' => 'value (date_input)', 'role' => 'Période initiale ; un couple de dates active le choix d’une plage.', 'effect_if_increased' => 'Une seule date donne un sélecteur de date simple.', 'starting_value' => 'Première et dernière date des données'],
                    ['name' => '@st.cache_data', 'role' => 'Met en cache le résultat de la fonction.', 'effect_if_increased' => 'Sans lui, le fichier est relu à chaque clic ; avec ttl= on fixe une durée de validité pour des données qui changent.', 'starting_value' => 'Sur toute fonction de chargement'],
                ],
            ],
        ],
    ],
];

$liens = [
    ['environnement-travail-python-r', 'bases-python-r', 'suivante'],
    ['environnement-travail-python-r', 'ligne-de-commande', 'suivante'],
    ['environnement-travail-python-r', 'notebooks-rapports-reproductibles', 'suivante'],
    ['ligne-de-commande', 'environnement-travail-python-r', 'precedente'],
    ['ligne-de-commande', 'git-github-donnees', 'suivante'],
    ['git-github-donnees', 'ligne-de-commande', 'precedente'],
    ['git-github-donnees', 'scripts-propres-fonctions', 'suivante'],
    ['notebooks-rapports-reproductibles', 'environnement-travail-python-r', 'precedente'],
    ['notebooks-rapports-reproductibles', 'rediger-resultats', 'suivante'],
    ['notebooks-rapports-reproductibles', 'shiny-tableau-de-bord', 'suivante'],
    ['optimisation-maximum-vraisemblance', 'descente-gradient', 'precedente'],
    ['optimisation-maximum-vraisemblance', 'regression-logistique', 'suivante'],
    ['optimisation-maximum-vraisemblance', 'regression-regularisee', 'suivante'],
    ['programmation-objet-python', 'fonctions-r-python', 'precedente'],
    ['programmation-objet-python', 'pipelines-preparation', 'suivante'],
    ['numpy-vectorisation-broadcasting', 'bases-python-r', 'precedente'],
    ['numpy-vectorisation-broadcasting', 'vecteurs-matrices', 'suivante'],
    ['numpy-vectorisation-broadcasting', 'manipuler-tableau', 'suivante'],
    ['polars-dataframes', 'manipuler-tableau', 'precedente'],
    ['polars-dataframes', 'data-table-r', 'alternative'],
    ['polars-dataframes', 'lire-ecrire-formats', 'suivante'],
    ['data-table-r', 'manipuler-tableau', 'precedente'],
    ['data-table-r', 'polars-dataframes', 'alternative'],
    ['data-table-r', 'agreger-grouper', 'suivante'],
    ['lire-ecrire-formats', 'charger-csv', 'precedente'],
    ['lire-ecrire-formats', 'importer-donnees-r', 'alternative'],
    ['lire-ecrire-formats', 'exporter-donnees-modeles', 'suivante'],
    ['scripts-propres-fonctions', 'fonctions-r-python', 'precedente'],
    ['scripts-propres-fonctions', 'programmation-objet-python', 'suivante'],
    ['scripts-propres-fonctions', 'git-github-donnees', 'suivante'],
    ['importer-donnees-r', 'charger-csv', 'precedente'],
    ['importer-donnees-r', 'lire-ecrire-formats', 'alternative'],
    ['importer-donnees-r', 'premier-contact-dataset', 'suivante'],
    ['shiny-tableau-de-bord', 'personnaliser-graphiques', 'precedente'],
    ['shiny-tableau-de-bord', 'notebooks-rapports-reproductibles', 'alternative'],
];

return [
    'taxonomies' => [],
    'fiches' => $fiches,
    'links' => $liens,
];
