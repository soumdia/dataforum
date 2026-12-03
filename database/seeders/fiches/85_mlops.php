<?php

// Lot 85 : MLOps et mise en production, onze fiches.
// Code non exécuté : la machine de vérification n'a ni Docker, ni MLflow, ni DVC, ni serveur web.
// Fil rouge : le modèle de régression des logements de Californie (logements_californie.csv),
// sorti du notebook pour devenir un projet, une API, une image Docker puis un pipeline surveillé.

$partie = 'Partie 15 : MLOps et mise en production';

$fiches = [
    [
        'slug' => 'notebook-vers-projet',
        'title' => 'Du notebook au projet : dossiers, modules et configuration',
        'level' => 'intermediaire',
        'summary' => 'Transformer un notebook d’exploration en projet rangé : arborescence de dossiers, code découpé en fonctions dans un module Python, réglages dans un fichier de configuration.',
        'principle' => 'Un notebook est parfait pour explorer, mais il se prête mal à la mise en production : les cellules peuvent être exécutées dans le désordre, les chemins et les réglages sont écrits en dur, et rien ne se teste ni ne se relance automatiquement. Passer au projet consiste à séparer trois choses. Les données et les modèles vont dans des dossiers dédiés (data, models), le code va dans un module (src/logements) découpé en fonctions courtes, et les réglages (chemin du fichier, graine, hyperparamètres) vont dans un fichier de configuration YAML. Le notebook reste dans notebooks, pour l’exploration et les graphiques. Le script d’entraînement se lance alors d’une seule commande, avec un fichier de configuration en argument : changer un hyperparamètre ne demande plus de toucher au code. Cette organisation prépare toutes les fiches suivantes : environnement, suivi des expériences, tests, API et conteneur.',
        'when_to_use' => [
            'Votre modèle est validé dans un notebook et doit être réentraîné régulièrement, par vous ou par quelqu’un d’autre.',
            'Plusieurs personnes travaillent sur le même code : des modules et des fonctions se relisent et se versionnent mieux que des cellules.',
            'Vous voulez écrire des tests, servir le modèle par une API ou l’intégrer dans un pipeline automatique.',
        ],
        'when_to_avoid' => [
            'Vous faites une exploration ponctuelle qui ne sera jamais relancée : un notebook propre suffit.',
            'Le projet tient en un seul petit script : une arborescence complète ajoute des dossiers vides sans bénéfice.',
            'Vous recopiez le notebook tel quel dans un fichier .py : sans découpage en fonctions ni configuration, le problème reste le même.',
        ],
        'result_reading' => 'La variante Bash crée l’arborescence et se termine par la liste des fichiers du projet : vous devez y voir configs/config.yaml, data/raw/logements_californie.csv, notebooks/01_exploration.ipynb, pyproject.toml, src/logements/__init__.py et src/logements/entrainement.py, puis models/modele_rf.joblib une fois l’entraînement lancé. Le script Python n’affiche qu’une ligne : la MAE (erreur absolue moyenne) sur le jeu de test, exprimée en centaines de milliers de dollars. Pour ce jeu de données et une forêt aléatoire, elle est habituellement de l’ordre de 0,3 ; une valeur proche de 0,9 (l’erreur d’une prédiction constante) signale un problème de colonnes ou de cible. Si Python répond « No module named logements », le paquet n’est pas installé : relancez pip install -e . depuis la racine du projet.',
        'report_sentence' => null,
        'common_errors' => [
            'Laisser des chemins absolus propres à votre machine (C:/Users/...) dans le code : utilisez des chemins relatifs à la racine du projet, lus dans la configuration.',
            'Exécuter le script depuis un autre dossier que la racine : les chemins relatifs de la configuration ne sont plus trouvés.',
            'Versionner les données et les modèles avec Git : le dépôt devient énorme. Ignorez-les dans .gitignore et confiez-les à DVC.',
            'Garder dans le module du code de notebook qui s’exécute à l’import (print, graphiques, entraînement) : protégez le lancement avec if __name__ == "__main__".',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-mlops', 'objectif-industrialiser', 'etape-deployer', 'outil-scikit-learn', 'outil-pandas', 'outil-git'],
        'variants' => [
            [
                'slug' => 'bash-arborescence',
                'language' => 'bash',
                'libraries' => ['coreutils', 'pip'],
                'target_versions' => ['Bash 5.2 (Git Bash, Linux ou macOS)', 'Python 3.12', 'pip 24'],
                'executed' => false,
                'code' => <<<'BASH'
# 1. Créer l'arborescence du projet, dans un dossier vide.
mkdir -p projet-logements && cd projet-logements
mkdir -p data/raw data/processed models notebooks configs src/logements tests

# 2. Ranger l'existant (adaptez les chemins de départ à votre machine).
cp ~/Downloads/logements_californie.csv data/raw/
mv ~/exploration.ipynb notebooks/01_exploration.ipynb

# 3. Le code devient un paquet Python : un dossier avec un fichier __init__.py.
touch src/logements/__init__.py src/logements/entrainement.py README.md

# 4. Les réglages sortent du code et vont dans un fichier de configuration.
cat > configs/config.yaml <<'EOF'
donnees:
  brutes: data/raw/logements_californie.csv
  cible: valeur_mediane
test_size: 0.2
graine: 42
modele:
  n_estimators: 200
  max_depth: 12
  n_jobs: -1
sortie: models/modele_rf.joblib
EOF

# 5. Décrire le paquet pour pouvoir l'installer (pip install -e .).
cat > pyproject.toml <<'EOF'
[project]
name = "logements"
version = "0.1.0"
requires-python = ">=3.11"
dependencies = ["pandas", "scikit-learn", "joblib", "pyyaml"]

[build-system]
requires = ["setuptools>=68"]
build-backend = "setuptools.build_meta"
EOF

# 6. Ne pas versionner avec Git les fichiers lourds ou générés.
printf '%s\n' .venv/ __pycache__/ .ipynb_checkpoints/ mlruns/ data/processed/ models/ > .gitignore

# 7. Installer le projet (dans un environnement virtuel activé), puis entraîner.
pip install -e .
python -m logements.entrainement --config configs/config.yaml
find . -type f -not -path "./.venv/*" | sort
BASH,
                'explanations' => [
                    ['title' => 'Créer les dossiers', 'explanation' => 'mkdir -p crée un dossier et ses parents sans erreur s’il existe déjà. Chaque dossier a un rôle : data/raw pour les données brutes, que l’on ne modifie jamais, data/processed pour les données préparées, models pour les modèles entraînés, notebooks pour l’exploration, configs pour les réglages, src/logements pour le code et tests pour les tests.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Ranger les fichiers existants', 'explanation' => 'Le CSV brut est copié dans data/raw et le notebook est déplacé dans notebooks, avec un numéro qui indique l’ordre de lecture. touch crée des fichiers vides : __init__.py fait de src/logements un paquet Python importable, entrainement.py recevra le code de la variante Python.', 'line_start' => 5, 'line_end' => 10],
                    ['title' => 'Écrire le fichier de configuration', 'explanation' => 'cat > fichier <<\'EOF\' écrit tout ce qui suit jusqu’à la ligne EOF dans le fichier. Les apostrophes autour de EOF empêchent Bash d’interpréter le contenu. Le YAML range les réglages par niveaux d’indentation : la section donnees regroupe le chemin et la cible, la section modele les hyperparamètres passés tels quels à RandomForestRegressor.', 'line_start' => 12, 'line_end' => 24],
                    ['title' => 'Décrire le paquet', 'explanation' => 'pyproject.toml est le fichier standard qui décrit un projet Python : son nom, sa version, la version de Python requise et ses dépendances. La section build-system indique l’outil de construction (setuptools), qui trouve tout seul le paquet rangé dans src.', 'line_start' => 26, 'line_end' => 37],
                    ['title' => 'Ignorer les fichiers générés', 'explanation' => 'printf écrit un élément par ligne dans .gitignore. Git ignorera l’environnement virtuel, les caches, les runs MLflow, les données préparées et les modèles : ils se régénèrent ou se versionnent autrement (DVC).', 'line_start' => 39, 'line_end' => 40],
                    ['title' => 'Installer et lancer', 'explanation' => 'pip install -e . installe le projet en mode modifiable (editable) : vos modifications du code sont prises en compte sans réinstaller. python -m logements.entrainement lance le module comme un programme. find liste enfin tous les fichiers du projet, hors environnement virtuel, pour vérifier la structure.', 'line_start' => 42, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'mkdir -p', 'role' => 'Crée un dossier et tous ses parents manquants, sans erreur s’il existe.', 'effect_if_increased' => 'Sans -p, la commande échoue si le dossier parent n’existe pas ou si le dossier existe déjà.', 'starting_value' => 'mkdir -p data/raw'],
                    ['name' => 'pip install -e .', 'role' => 'Installe le projet du dossier courant en mode modifiable.', 'effect_if_increased' => 'Sans -e, le code est copié dans l’environnement : chaque modification demande une réinstallation.', 'starting_value' => 'Toujours -e pendant le développement'],
                    ['name' => 'requires-python', 'role' => 'Versions de Python acceptées par le projet.', 'effect_if_increased' => 'Une borne plus haute (>=3.12) refuse l’installation sur des machines plus anciennes.', 'starting_value' => '">=3.11"'],
                ],
            ],
            [
                'slug' => 'python-module',
                'language' => 'python',
                'libraries' => ['pandas', 'scikit-learn', 'joblib', 'pyyaml'],
                'target_versions' => ['Python 3.12', 'pandas 2.2', 'scikit-learn 1.5', 'joblib 1.4', 'PyYAML 6.0'],
                'executed' => false,
                'code' => <<<'PY'
"""Entraînement du modèle de prix des logements (src/logements/entrainement.py)."""
import argparse
from pathlib import Path

import joblib
import pandas as pd
import yaml
from sklearn.ensemble import RandomForestRegressor
from sklearn.metrics import mean_absolute_error
from sklearn.model_selection import train_test_split


def charger_config(chemin: str) -> dict:
    """Lit le fichier YAML de configuration et renvoie un dictionnaire."""
    with open(chemin, encoding="utf-8") as fichier:
        return yaml.safe_load(fichier)


def charger_donnees(chemin_csv: str, cible: str) -> tuple[pd.DataFrame, pd.Series]:
    donnees = pd.read_csv(chemin_csv)
    return donnees.drop(columns=[cible]), donnees[cible]


def entrainer(config: dict) -> float:
    X, y = charger_donnees(config["donnees"]["brutes"], config["donnees"]["cible"])
    X_train, X_test, y_train, y_test = train_test_split(
        X, y, test_size=config["test_size"], random_state=config["graine"]
    )
    modele = RandomForestRegressor(**config["modele"], random_state=config["graine"])
    modele.fit(X_train, y_train)
    mae = mean_absolute_error(y_test, modele.predict(X_test))
    Path(config["sortie"]).parent.mkdir(parents=True, exist_ok=True)
    joblib.dump(modele, config["sortie"])
    return mae


def main() -> None:
    parser = argparse.ArgumentParser(description="Entraîne le modèle de prix des logements.")
    parser.add_argument("--config", default="configs/config.yaml")
    args = parser.parse_args()
    mae = entrainer(charger_config(args.config))
    print(f"MAE sur le jeu de test : {mae:.3f} (centaines de milliers de dollars)")


if __name__ == "__main__":
    main()
PY,
                'explanations' => [
                    ['title' => 'En-tête et imports', 'explanation' => 'La première ligne est une docstring qui dit à quoi sert le fichier. Les imports sont regroupés en haut : la bibliothèque standard (argparse pour les arguments de la ligne de commande, pathlib pour les chemins), puis les librairies installées. PyYAML s’importe sous le nom yaml.', 'line_start' => 1, 'line_end' => 10],
                    ['title' => 'Deux fonctions de chargement', 'explanation' => 'charger_config ouvre le fichier YAML et le transforme en dictionnaire Python avec yaml.safe_load (safe_load refuse d’exécuter du code caché dans le fichier). charger_donnees lit le CSV et sépare les variables explicatives X de la cible y. Chaque fonction fait une seule chose et pourra être testée à part.', 'line_start' => 13, 'line_end' => 21],
                    ['title' => 'La fonction d’entraînement', 'explanation' => 'Tous les réglages viennent du dictionnaire config : proportion de test, graine, hyperparamètres. **config["modele"] déplie le dictionnaire en arguments nommés (n_estimators=200, max_depth=12, n_jobs=-1). La fonction mesure la MAE sur le test, crée le dossier de sortie s’il manque, sauvegarde le modèle avec joblib et renvoie la MAE au lieu de l’afficher.', 'line_start' => 24, 'line_end' => 34],
                    ['title' => 'Le point d’entrée', 'explanation' => 'main lit l’option --config de la ligne de commande (avec une valeur par défaut), lance l’entraînement et affiche le résultat. Le test if __name__ == "__main__" n’appelle main que si le fichier est lancé comme programme : un import du module (par exemple dans un test) n’entraîne rien.', 'line_start' => 37, 'line_end' => 46],
                ],
                'parameters' => [
                    ['name' => '--config', 'role' => 'Chemin du fichier de configuration à utiliser.', 'effect_if_increased' => 'Un autre fichier (configs/rapide.yaml) change tous les réglages sans toucher au code.', 'starting_value' => 'configs/config.yaml'],
                    ['name' => 'test_size (configuration)', 'role' => 'Part des données réservée à l’évaluation.', 'effect_if_increased' => 'Plus de test donne une MAE plus fiable mais moins de données pour apprendre.', 'starting_value' => '0.2'],
                    ['name' => 'graine (configuration)', 'role' => 'Graine aléatoire du découpage et de la forêt.', 'effect_if_increased' => 'Changer la graine fait varier légèrement la MAE ; la fixer rend le résultat reproductible.', 'starting_value' => '42'],
                    ['name' => 'modele (configuration)', 'role' => 'Hyperparamètres transmis à RandomForestRegressor.', 'effect_if_increased' => 'Plus d’arbres (n_estimators) stabilise la prédiction mais allonge l’entraînement ; max_depth plus grand rend les arbres plus complexes.', 'starting_value' => 'n_estimators 200, max_depth 12'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'environnements-reproductibles',
        'title' => 'Environnements reproductibles : requirements, conda, Poetry, uv et renv',
        'level' => 'debutant',
        'summary' => 'Figer les versions des librairies d’un projet pour que le même code donne le même résultat sur une autre machine : pip et requirements.txt, conda, Poetry, uv en Python, renv en R.',
        'principle' => 'Un modèle entraîné avec scikit-learn 1.5 peut refuser de se charger, ou donner des résultats légèrement différents, avec une autre version. Un environnement reproductible règle ce problème : chaque projet a sa propre liste de librairies, avec leurs versions exactes, isolée des autres projets de la machine. En Python, venv crée l’environnement et pip freeze écrit les versions dans requirements.txt ; conda fait de même avec environment.yml et sait aussi installer des logiciels non Python. Poetry et uv vont plus loin : vous déclarez les dépendances dans pyproject.toml et l’outil calcule un fichier de verrouillage (poetry.lock, uv.lock) qui fixe toutes les versions, y compris celles des dépendances indirectes. En R, renv crée une bibliothèque de packages propre au projet et note les versions dans renv.lock. Dans tous les cas, le fichier de versions est versionné avec Git, l’environnement lui-même ne l’est pas.',
        'when_to_use' => [
            'Dès qu’un projet doit être relancé plus tard, par vous ou par un collègue, ou déployé sur un serveur.',
            'Vous travaillez sur plusieurs projets qui demandent des versions différentes de la même librairie.',
            'Vous préparez une image Docker ou une intégration continue : elles installent les librairies à partir du fichier de versions.',
        ],
        'when_to_avoid' => [
            'Un essai de cinq minutes dans un notebook jetable : l’environnement de base suffit.',
            'Mélanger plusieurs outils dans le même projet (conda et Poetry, pip et uv) : choisissez-en un seul, sinon les fichiers de versions se contredisent.',
            'Compter sur un fichier de versions pour figer aussi le système (version de Python, bibliothèques système) : il faut alors conda ou Docker.',
        ],
        'result_reading' => 'Chaque option produit un fichier texte à versionner : requirements.txt contient une ligne nom==version par librairie (pandas==2.2.3 par exemple, et aussi numpy, scipy, joblib qui sont des dépendances indirectes) ; environment.lock.yml liste les paquets conda ; poetry.lock et uv.lock sont longs et ne se lisent pas à la main. Côté R, renv::status() doit répondre que le projet est synchronisé ; renv.lock commence par la version de R et le dépôt utilisé (CRAN), puis contient une entrée par package avec sa version. sessionInfo() affiche la version de R et celle des packages chargés : comparez-les entre deux machines. Si renv::status() signale des packages utilisés mais non enregistrés, relancez renv::snapshot().',
        'report_sentence' => null,
        'common_errors' => [
            'Installer les librairies sans activer l’environnement : elles partent dans le Python du système et le fichier de versions ne les contient pas.',
            'Écrire requirements.txt à la main sans versions (pandas, scikit-learn) : dans six mois, pip installera des versions différentes.',
            'Versionner le dossier .venv ou renv/library avec Git : ce sont des centaines de mégaoctets propres à votre système. Versionnez uniquement le fichier de versions.',
            'Oublier de relancer pip freeze, poetry lock ou renv::snapshot après avoir ajouté une librairie : le fichier ne correspond plus au code.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-mlops', 'objectif-industrialiser', 'etape-deployer', 'outil-scikit-learn', 'outil-renv'],
        'variants' => [
            [
                'slug' => 'bash-pip-conda-poetry-uv',
                'language' => 'bash',
                'libraries' => ['venv', 'pip', 'conda', 'Poetry', 'uv'],
                'target_versions' => ['Python 3.12', 'pip 24', 'conda 24', 'Poetry 2.0', 'uv 0.5'],
                'executed' => false,
                'code' => <<<'BASH'
# Choisissez UNE option par projet. Chacune produit un fichier qui fige les versions.

# Option 1 : venv + pip + requirements.txt (outils livrés avec Python).
python -m venv .venv
source .venv/bin/activate        # sous Windows (Git Bash) : source .venv/Scripts/activate
pip install pandas==2.2.3 scikit-learn==1.5.2 joblib==1.4.2 pyyaml==6.0.2
pip freeze > requirements.txt    # note la version exacte de tout ce qui est installé
pip install -r requirements.txt  # sur une autre machine : recrée le même environnement

# Option 2 : conda, utile pour des dépendances non Python (GDAL, CUDA...).
cat > environment.yml <<'EOF'
name: logements
channels:
  - conda-forge
dependencies:
  - python=3.12
  - pandas=2.2
  - scikit-learn=1.5
  - joblib
  - pyyaml
EOF
conda env create -f environment.yml
conda activate logements
conda env export --no-builds > environment.lock.yml   # versions exactes

# Option 3 : Poetry (dans un dossier sans pyproject.toml ; sinon, passez à poetry add).
poetry init --name logements --python ">=3.11" --no-interaction
poetry add pandas scikit-learn joblib pyyaml
poetry add --group dev pytest
poetry install                   # sur une autre machine : installe d'après poetry.lock
poetry run python src/logements/entrainement.py

# Option 4 : uv, même logique que Poetry, en beaucoup plus rapide (uv.lock).
uv init --python 3.12
uv add pandas scikit-learn joblib pyyaml
uv add --dev pytest
uv sync                          # sur une autre machine : installe d'après uv.lock
uv run python src/logements/entrainement.py
BASH,
                'explanations' => [
                    ['title' => 'Une seule option par projet', 'explanation' => 'Les quatre options répondent au même besoin. Elles sont présentées ensemble pour comparaison, mais un projet n’en utilise qu’une : sinon deux fichiers de versions coexistent et finissent par se contredire.', 'line_start' => 1, 'line_end' => 1],
                    ['title' => 'venv et pip', 'explanation' => 'python -m venv .venv crée un environnement isolé dans le dossier .venv ; source …/activate l’active pour le terminal courant (le chemin diffère sous Windows). pip install avec ==version installe des versions précises. pip freeze écrit la liste complète, dépendances indirectes comprises, dans requirements.txt ; pip install -r la réinstalle ailleurs.', 'line_start' => 3, 'line_end' => 8],
                    ['title' => 'conda et environment.yml', 'explanation' => 'Le fichier environment.yml donne le nom de l’environnement, le canal de téléchargement (conda-forge, le plus complet) et les dépendances, y compris la version de Python elle-même. conda env create le construit, conda activate l’active. conda env export --no-builds écrit les versions exactes obtenues, sans les identifiants de compilation propres à votre système.', 'line_start' => 10, 'line_end' => 24],
                    ['title' => 'Poetry', 'explanation' => 'poetry init crée pyproject.toml sans poser de questions (--no-interaction). poetry add ajoute une dépendance et met à jour poetry.lock ; --group dev range pytest à part, car il ne sert pas en production. poetry install recrée l’environnement d’après le fichier de verrouillage, et poetry run exécute une commande dans cet environnement sans l’activer.', 'line_start' => 26, 'line_end' => 31],
                    ['title' => 'uv', 'explanation' => 'uv reprend la même logique avec des commandes très proches : init, add, add --dev pour les outils de développement, sync pour installer exactement ce que décrit uv.lock, run pour exécuter. Il télécharge au besoin la version de Python demandée et installe les paquets beaucoup plus vite que pip.', 'line_start' => 33, 'line_end' => 38],
                ],
                'parameters' => [
                    ['name' => '==version', 'role' => 'Fixe la version exacte d’une librairie à installer.', 'effect_if_increased' => 'Une contrainte plus souple (>=2.2) accepte les versions futures, au risque d’un comportement différent.', 'starting_value' => 'Versions exactes dans le fichier de verrouillage'],
                    ['name' => '--no-builds', 'role' => 'Retire de l’export conda les identifiants de compilation.', 'effect_if_increased' => 'Sans cette option, le fichier ne s’installe souvent que sur le même système d’exploitation.', 'starting_value' => 'Toujours pour un fichier partagé'],
                    ['name' => '--group dev / --dev', 'role' => 'Range une dépendance parmi les outils de développement (tests, formatage).', 'effect_if_increased' => 'Sans cette option, pytest serait installé aussi en production, dans l’image Docker par exemple.', 'starting_value' => 'pytest, ruff en dev'],
                ],
            ],
            [
                'slug' => 'r-renv',
                'language' => 'r',
                'libraries' => ['renv', 'ranger', 'readr'],
                'target_versions' => ['R 4.4', 'renv 1.0', 'ranger 0.17', 'readr 2.1'],
                'executed' => false,
                'code' => <<<'RCODE'
# Dans le dossier du projet R, une seule fois.
install.packages("renv")
renv::init()        # crée renv.lock, le dossier renv/ et un .Rprofile qui active l'environnement

# Les packages s'installent dans la bibliothèque du projet, pas dans celle de R.
renv::install(c("ranger", "readr"))

# Le code du projet s'écrit normalement.
library(ranger)
logements <- readr::read_csv("data/raw/logements_californie.csv", show_col_types = FALSE)
modele <- ranger(valeur_mediane ~ ., data = logements, num.trees = 200, seed = 42)
dir.create("models", showWarnings = FALSE)
saveRDS(modele, "models/modele_ranger.rds")

# Enregistrer les versions exactes des packages utilisés dans renv.lock.
renv::snapshot()
renv::status()      # signale un package utilisé mais absent de renv.lock, ou l'inverse

# Sur une autre machine, après avoir copié le projet (git clone) :
renv::restore()     # réinstalle exactement les versions notées dans renv.lock

# Pour vérifier : version de R, packages chargés, début du fichier de versions.
sessionInfo()
cat(readLines("renv.lock", n = 12), sep = "\n")
RCODE,
                'explanations' => [
                    ['title' => 'Initialiser renv', 'explanation' => 'renv s’installe une fois, comme un package ordinaire. renv::init() transforme le dossier courant en projet isolé : il crée une bibliothèque de packages propre au projet (renv/library), un fichier renv.lock et un .Rprofile qui active cet environnement à chaque ouverture du projet.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Installer les packages du projet', 'explanation' => 'renv::install installe les packages dans la bibliothèque du projet. Un autre projet de la même machine peut donc utiliser une autre version de ranger sans conflit.', 'line_start' => 5, 'line_end' => 6],
                    ['title' => 'Le code ne change pas', 'explanation' => 'Le code s’écrit comme d’habitude : ici, on lit les logements, on entraîne une forêt aléatoire ranger de 200 arbres avec une graine fixe, et on sauvegarde le modèle au format RDS. Ce fichier sera réutilisé par l’API plumber et l’application Shiny des fiches suivantes.', 'line_start' => 8, 'line_end' => 13],
                    ['title' => 'Enregistrer les versions', 'explanation' => 'renv::snapshot() parcourt le code du projet, repère les packages utilisés et écrit leurs versions dans renv.lock. renv::status() compare ce fichier, la bibliothèque et le code, et signale toute différence.', 'line_start' => 15, 'line_end' => 17],
                    ['title' => 'Restaurer sur une autre machine', 'explanation' => 'Après avoir récupéré le projet (code et renv.lock), renv::restore() réinstalle exactement les versions notées. C’est l’équivalent R de pip install -r requirements.txt.', 'line_start' => 19, 'line_end' => 20],
                    ['title' => 'Vérifier', 'explanation' => 'sessionInfo() affiche la version de R, le système et les versions des packages chargés. readLines lit les 12 premières lignes de renv.lock, un fichier JSON, pour voir sa structure.', 'line_start' => 22, 'line_end' => 24],
                ],
                'parameters' => [
                    ['name' => 'renv::snapshot()', 'role' => 'Écrit dans renv.lock les versions des packages utilisés par le code.', 'effect_if_increased' => 'Avec type = "all", il enregistre tous les packages de la bibliothèque, même ceux que le code n’utilise pas.', 'starting_value' => 'Type par défaut (packages réellement utilisés)'],
                    ['name' => 'seed', 'role' => 'Graine aléatoire de ranger.', 'effect_if_increased' => 'Une autre valeur change légèrement le modèle ; la fixer rend l’entraînement reproductible.', 'starting_value' => '42'],
                    ['name' => 'num.trees', 'role' => 'Nombre d’arbres de la forêt.', 'effect_if_increased' => 'Plus d’arbres stabilise les prédictions mais grossit le fichier RDS.', 'starting_value' => '200'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'suivi-experiences-mlflow',
        'title' => 'Suivi des expériences avec MLflow : paramètres, métriques et modèles',
        'level' => 'intermediaire',
        'summary' => 'Enregistrer automatiquement, pour chaque entraînement, les hyperparamètres, les métriques et le modèle avec MLflow, puis comparer les essais et recharger le meilleur.',
        'principle' => 'Quand on essaie plusieurs réglages, on perd vite la trace de ce qui a donné quel score : un tableau tenu à la main est incomplet et le modèle correspondant a souvent été écrasé. MLflow Tracking enregistre chaque entraînement sous forme de run (exécution) rangé dans une expérience. Pour chaque run, vous journalisez les paramètres (log_params), les métriques (log_metric) et le modèle lui-même (log_model), avec sa signature, c’est-à-dire les colonnes attendues en entrée. Tout est stocké dans un dossier local (mlruns) ou sur un serveur MLflow partagé par l’équipe. On compare ensuite les runs dans une interface web ou par programme avec search_runs, et on recharge n’importe quel modèle par son identifiant. Le Model Registry de MLflow permet en plus de donner un nom et une version au modèle retenu pour la production.',
        'when_to_use' => [
            'Vous comparez plusieurs modèles ou réglages et voulez retrouver plus tard lequel a donné quel score, avec quel code et quelles données.',
            'Plusieurs personnes entraînent des modèles sur le même problème et doivent partager leurs résultats.',
            'Vous voulez conserver chaque modèle entraîné avec sa signature pour le déployer ensuite sans ambiguïté.',
        ],
        'when_to_avoid' => [
            'Un seul entraînement, jamais relancé : une ligne dans le rapport suffit.',
            'Vous comptez sur MLflow pour versionner les données : il note un chemin ou une étiquette, pas le contenu du fichier. Utilisez DVC pour cela.',
            'La recherche d’hyperparamètres est très large (des milliers de combinaisons) : journalisez le résumé de la recherche plutôt qu’un run par combinaison, ou utilisez les runs imbriqués.',
        ],
        'result_reading' => 'Le premier print affiche un tableau de trois lignes, une par run, trié de la plus petite MAE à la plus grande : nom du run, profondeur (6, 12 ou None, qui veut dire sans limite), MAE et R². Attendez-vous à ce que la profondeur 6 soit nettement moins bonne que les deux autres, et à des MAE de l’ordre de 0,3 à 0,4 (centaines de milliers de dollars). Le second print affiche trois prédictions du meilleur modèle rechargé : ce sont des valeurs entre 0,15 et 5, l’échelle de la cible. Dans l’interface mlflow ui, l’expérience prix-logements contient les trois runs ; en les cochant puis en cliquant sur Compare, vous obtenez un graphique des métriques selon les paramètres. Si search_runs renvoie un tableau vide, vérifiez que set_tracking_uri pointe vers le même dossier que pendant l’entraînement.',
        'report_sentence' => null,
        'common_errors' => [
            'Journaliser des métriques calculées sur le jeu d’entraînement : elles sont trop optimistes. Journalisez toujours la métrique du jeu de test ou de validation.',
            'Lancer les scripts depuis des dossiers différents avec l’URI par défaut : les runs se dispersent dans plusieurs dossiers mlruns.',
            'Oublier la signature et l’exemple d’entrée : au déploiement, rien ne dit quelles colonnes et quels types le modèle attend.',
            'Journaliser un paramètre après coup à la main : seul ce qui est journalisé dans le même run, par le code, est fiable.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-mlops', 'objectif-industrialiser', 'etape-evaluer', 'etape-deployer', 'outil-mlflow', 'outil-scikit-learn', 'outil-pandas'],
        'variants' => [
            [
                'slug' => 'python-mlflow',
                'language' => 'python',
                'libraries' => ['mlflow', 'pandas', 'scikit-learn'],
                'target_versions' => ['Python 3.12', 'MLflow 2.17', 'pandas 2.2', 'scikit-learn 1.5'],
                'executed' => false,
                'code' => <<<'PY'
import mlflow
import mlflow.sklearn
import pandas as pd
from mlflow.models import infer_signature
from sklearn.ensemble import RandomForestRegressor
from sklearn.metrics import mean_absolute_error, r2_score
from sklearn.model_selection import train_test_split

logements = pd.read_csv("logements_californie.csv")
X = logements.drop(columns="valeur_mediane")
y = logements["valeur_mediane"]
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)

mlflow.set_tracking_uri("file:./mlruns")   # stockage local ; en équipe, l'adresse d'un serveur MLflow
mlflow.set_experiment("prix-logements")

for profondeur in [6, 12, None]:
    with mlflow.start_run(run_name=f"rf-profondeur-{profondeur}"):
        params = {"n_estimators": 200, "max_depth": profondeur, "random_state": 42}
        modele = RandomForestRegressor(**params, n_jobs=-1).fit(X_train, y_train)
        pred = modele.predict(X_test)
        mlflow.log_params(params)
        mlflow.log_metric("mae", mean_absolute_error(y_test, pred))
        mlflow.log_metric("r2", r2_score(y_test, pred))
        mlflow.set_tag("donnees", "logements_californie.csv")
        mlflow.sklearn.log_model(
            modele,
            artifact_path="modele",
            signature=infer_signature(X_test, pred),
            input_example=X_test.head(3),
        )

# Comparer les runs par programme et recharger le meilleur modèle.
runs = mlflow.search_runs(experiment_names=["prix-logements"], order_by=["metrics.mae ASC"])
print(runs[["tags.mlflow.runName", "params.max_depth", "metrics.mae", "metrics.r2"]].round(3))
meilleur = runs.loc[0, "run_id"]
modele_charge = mlflow.sklearn.load_model(f"runs:/{meilleur}/modele")
print(modele_charge.predict(X_test.head(3)).round(3))

# Interface web pour comparer les runs : mlflow ui --backend-store-uri ./mlruns
# puis ouvrir http://127.0.0.1:5000 dans le navigateur.
PY,
                'explanations' => [
                    ['title' => 'Imports', 'explanation' => 'mlflow fournit le suivi des expériences ; mlflow.sklearn sait sauvegarder et recharger un modèle scikit-learn ; infer_signature déduit la signature du modèle (colonnes et types en entrée, type de la sortie).', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Préparer les données', 'explanation' => 'On lit les logements, on sépare les huit variables explicatives de la cible valeur_mediane et on garde 20 % des quartiers pour le test, avec une graine fixe pour que tous les runs soient évalués sur le même jeu de test.', 'line_start' => 9, 'line_end' => 12],
                    ['title' => 'Choisir où stocker les runs', 'explanation' => 'set_tracking_uri indique où MLflow range les runs : ici un dossier mlruns local, sinon l’adresse http d’un serveur partagé. set_experiment choisit l’expérience (le classeur qui regroupe les runs d’un même problème) et la crée si elle n’existe pas.', 'line_start' => 14, 'line_end' => 15],
                    ['title' => 'Un run par réglage', 'explanation' => 'La boucle essaie trois profondeurs d’arbre. with mlflow.start_run ouvre un run et le ferme proprement à la fin du bloc, même en cas d’erreur. On entraîne la forêt et on prédit le jeu de test.', 'line_start' => 17, 'line_end' => 21],
                    ['title' => 'Journaliser paramètres, métriques et modèle', 'explanation' => 'log_params enregistre le dictionnaire des réglages, log_metric chaque métrique de test, set_tag une information libre (ici le fichier de données). log_model sauvegarde le modèle dans le sous-dossier modele du run, avec sa signature et trois lignes d’exemple : un futur utilisateur saura exactement quoi lui fournir.', 'line_start' => 22, 'line_end' => 31],
                    ['title' => 'Comparer et recharger', 'explanation' => 'search_runs renvoie un DataFrame pandas, une ligne par run, trié par MAE croissante. Les colonnes portent des préfixes : params., metrics., tags. La première ligne est donc le meilleur run ; son modèle se recharge avec l’adresse runs:/<identifiant>/modele.', 'line_start' => 33, 'line_end' => 38],
                    ['title' => 'L’interface web', 'explanation' => 'La commande mlflow ui, lancée dans un terminal depuis le même dossier, ouvre une interface qui liste les runs, permet de les trier, de les comparer graphiquement et de télécharger les modèles.', 'line_start' => 40, 'line_end' => 41],
                ],
                'parameters' => [
                    ['name' => 'set_tracking_uri', 'role' => 'Emplacement où MLflow écrit et lit les runs.', 'effect_if_increased' => 'Une adresse de serveur (http://mlflow.mon-equipe:5000) partage les runs avec toute l’équipe.', 'starting_value' => '"file:./mlruns"'],
                    ['name' => 'run_name', 'role' => 'Nom lisible du run dans l’interface.', 'effect_if_increased' => 'Sans nom, MLflow en génère un au hasard, difficile à retrouver.', 'starting_value' => 'Un nom qui résume le réglage'],
                    ['name' => 'artifact_path', 'role' => 'Sous-dossier du run où le modèle est rangé (renommé name à partir de MLflow 3).', 'effect_if_increased' => 'Il doit correspondre à l’adresse utilisée au rechargement (runs:/…/modele).', 'starting_value' => '"modele"'],
                    ['name' => 'order_by', 'role' => 'Tri des runs renvoyés par search_runs.', 'effect_if_increased' => 'DESC au lieu de ASC met en tête la plus grande valeur (utile pour R² ou une AUC).', 'starting_value' => '["metrics.mae ASC"]'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'versionner-donnees-dvc',
        'title' => 'Versionner les données avec DVC',
        'level' => 'intermediaire',
        'summary' => 'Garder l’historique des fichiers de données et des modèles avec DVC, à côté du code versionné par Git : ajouter, stocker, revenir à une version et rejouer un pipeline.',
        'principle' => 'Git est fait pour le code : il garde chaque version de chaque fichier, ce qui devient ingérable avec un CSV de plusieurs centaines de mégaoctets ou un modèle entraîné. DVC (Data Version Control) résout ce problème en laissant les gros fichiers hors de Git. Pour chaque fichier suivi, DVC écrit un petit fichier texte .dvc qui contient son empreinte (un hachage md5) et sa taille ; c’est ce petit fichier que Git versionne. Le contenu réel est copié dans un cache local, puis envoyé avec dvc push vers un stockage distant (dossier partagé, S3, Azure, Google Drive). Revenir à une ancienne version des données revient alors à revenir à un ancien fichier .dvc avec Git, puis à demander à DVC le contenu correspondant. DVC sait aussi décrire un pipeline (dvc.yaml) et ne relancer que les étapes dont les entrées ont changé.',
        'when_to_use' => [
            'Les données d’entraînement évoluent (nouvelles extractions, corrections) et vous devez savoir sur quelle version chaque modèle a été entraîné.',
            'Les fichiers sont trop gros pour Git, mais vous voulez que code, données et modèle restent liés dans le même historique.',
            'Un collègue doit pouvoir reproduire exactement votre entraînement avec git clone puis dvc pull.',
        ],
        'when_to_avoid' => [
            'Les données sont petites (quelques mégaoctets) et changent rarement : Git seul, ou Git LFS, suffit.',
            'Les données vivent dans une base qui garde déjà son historique (tables datées, instantanés) : versionnez plutôt la requête et la date d’extraction.',
            'Les données sont personnelles et ne doivent pas être copiées : vérifiez d’abord où se trouve le stockage distant et qui y a accès.',
        ],
        'result_reading' => 'dvc add affiche quelques lignes qui rappellent d’ajouter à Git le fichier .dvc et le .gitignore créés. Ouvrez data/raw/logements_californie.csv.dvc : vous devez y lire une section outs avec md5 (32 caractères hexadécimaux), size (la taille en octets) et path. Après la version 2, cette empreinte change ; git log -p sur ce fichier montre donc l’historique des données. dvc push indique le nombre de fichiers envoyés (1 la première fois, 0 si rien n’a changé). dvc repro affiche Running stage entrainer puis la sortie du script ; relancé sans modification, il répond que le pipeline est à jour et ne refait rien. Si dvc pull échoue, vérifiez que le stockage distant est accessible depuis la machine (chemin monté, identifiants).',
        'report_sentence' => null,
        'common_errors' => [
            'Ajouter le CSV lui-même à Git en plus de DVC : le dépôt grossit et DVC signale un conflit. Seuls le fichier .dvc et le .gitignore vont dans Git.',
            'Faire git commit sans dvc push : vos collègues récupèrent une empreinte qui pointe vers des données absentes du stockage.',
            'Changer de version avec git checkout sans lancer dvc checkout : le fichier .dvc et le CSV ne correspondent plus.',
            'Choisir un stockage distant que seule votre machine voit (disque local) alors que l’intégration continue doit récupérer les données.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-mlops', 'objectif-industrialiser', 'etape-preparer', 'etape-deployer', 'outil-dvc', 'outil-git'],
        'variants' => [
            [
                'slug' => 'bash-dvc',
                'language' => 'bash',
                'libraries' => ['dvc', 'git'],
                'target_versions' => ['DVC 3.58', 'Git 2.47'],
                'executed' => false,
                'code' => <<<'BASH'
# Prérequis : Git et DVC sont installés (pip install dvc), on part du projet de la fiche 1.
cd projet-logements
git init
dvc init                                   # crée le dossier .dvc/ et le prépare pour Git
git commit -m "Initialiser DVC"

# 1. Confier le fichier de données à DVC.
dvc add data/raw/logements_californie.csv
git add data/raw/logements_californie.csv.dvc data/raw/.gitignore
git commit -m "Données brutes, version 1"
git tag donnees-v1

# 2. Déclarer un stockage distant (dossier partagé, S3, Azure, Google Drive...).
dvc remote add -d stockage /mnt/partage/dvc-logements
git add .dvc/config
git commit -m "Stockage DVC partagé"
dvc push                                   # copie les données dans le stockage

# 3. Les données changent : on enregistre une nouvelle version.
cp ~/Downloads/logements_californie_2025.csv data/raw/logements_californie.csv
dvc add data/raw/logements_californie.csv
git commit -am "Données brutes, version 2"
git tag donnees-v2
dvc push

# 4. Revenir aux données de la version 1 (git checkout main -- ... pour revenir ensuite).
git checkout donnees-v1 -- data/raw/logements_californie.csv.dvc
dvc checkout data/raw/logements_californie.csv.dvc

# 5. Une étape de pipeline : DVC relance l'entraînement si données, code ou réglages changent.
dvc stage add -n entrainer \
  -d data/raw/logements_californie.csv -d src/logements/entrainement.py -d configs/config.yaml \
  -o models/modele_rf.joblib \
  python -m logements.entrainement --config configs/config.yaml
dvc repro                                  # exécute seulement les étapes à refaire
git add dvc.yaml dvc.lock
git commit -m "Étape d'entraînement suivie par DVC"

# 6. Un collègue récupère le code, puis les données et le modèle correspondants.
git clone https://github.com/mon-equipe/projet-logements.git && cd projet-logements
dvc pull
BASH,
                'explanations' => [
                    ['title' => 'Initialiser Git et DVC', 'explanation' => 'git init crée le dépôt Git du projet. dvc init crée le dossier .dvc (configuration et cache) et ajoute ses fichiers à l’index de Git ; le commit qui suit les enregistre.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Suivre le fichier de données', 'explanation' => 'dvc add calcule l’empreinte du CSV, le copie dans le cache de DVC, écrit logements_californie.csv.dvc et ajoute le CSV au .gitignore du dossier. On versionne avec Git ces deux petits fichiers, puis on pose une étiquette (tag) donnees-v1 pour retrouver facilement cette version.', 'line_start' => 7, 'line_end' => 11],
                    ['title' => 'Le stockage distant', 'explanation' => 'dvc remote add déclare un stockage nommé stockage ; -d en fait le stockage par défaut. Ici c’est un dossier partagé, mais l’adresse peut être s3://bucket/dossier ou azure://… La configuration (.dvc/config) va dans Git, les identifiants jamais. dvc push envoie le contenu du cache vers ce stockage.', 'line_start' => 13, 'line_end' => 17],
                    ['title' => 'Enregistrer une nouvelle version', 'explanation' => 'Le CSV est remplacé par une nouvelle extraction. dvc add recalcule l’empreinte et met à jour le fichier .dvc ; git commit -am enregistre ce fichier modifié. Après l’étiquette donnees-v2, dvc push envoie la nouvelle version : les deux versions sont désormais dans le stockage.', 'line_start' => 19, 'line_end' => 24],
                    ['title' => 'Revenir à une ancienne version', 'explanation' => 'git checkout donnees-v1 -- fichier.dvc remet seulement le petit fichier .dvc dans son état de la version 1. dvc checkout lit cette empreinte et remplace le CSV par le contenu correspondant, pris dans le cache.', 'line_start' => 26, 'line_end' => 28],
                    ['title' => 'Décrire une étape de pipeline', 'explanation' => 'dvc stage add écrit dans dvc.yaml une étape nommée entrainer : ses dépendances (-d), sa sortie (-o) et la commande à lancer. dvc repro exécute l’étape, puis note dans dvc.lock les empreintes de ses entrées et de sa sortie. Au prochain dvc repro, l’étape n’est relancée que si l’une des dépendances a changé.', 'line_start' => 30, 'line_end' => 37],
                    ['title' => 'Récupérer le projet ailleurs', 'explanation' => 'git clone récupère le code et les fichiers .dvc, dvc.yaml et dvc.lock ; dvc pull télécharge depuis le stockage les données et le modèle qui correspondent exactement à ces empreintes.', 'line_start' => 39, 'line_end' => 41],
                ],
                'parameters' => [
                    ['name' => '-d (dvc remote add)', 'role' => 'Fait du stockage déclaré le stockage par défaut.', 'effect_if_increased' => 'Sans -d, il faut préciser -r stockage à chaque dvc push ou dvc pull.', 'starting_value' => 'Toujours -d pour le premier stockage'],
                    ['name' => '-d (dvc stage add)', 'role' => 'Déclare une dépendance de l’étape : un fichier dont le changement impose de relancer.', 'effect_if_increased' => 'Oublier une dépendance (la configuration) fait croire à DVC que le modèle est à jour alors qu’il ne l’est pas.', 'starting_value' => 'Données, code et configuration'],
                    ['name' => '-o', 'role' => 'Déclare une sortie de l’étape, suivie et mise en cache par DVC.', 'effect_if_increased' => 'Chaque sortie déclarée est versionnée et partagée par dvc push.', 'starting_value' => 'models/modele_rf.joblib'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'servir-modele-api',
        'title' => 'Servir un modèle par une API : FastAPI et plumber',
        'level' => 'intermediaire',
        'summary' => 'Rendre un modèle entraîné interrogeable par d’autres programmes : une API web qui reçoit les caractéristiques d’un quartier en JSON et renvoie la prédiction, avec FastAPI ou plumber.',
        'principle' => 'Un modèle sauvegardé dans un fichier ne sert qu’à ceux qui savent le charger en Python ou en R. Une API (Application Programming Interface, interface de programmation) web le rend utilisable par n’importe quel programme : un site, une application mobile ou un autre service envoie une requête HTTP avec les données au format JSON et reçoit la prédiction en retour. Le serveur charge le modèle une seule fois au démarrage, puis répond à chaque requête en quelques millisecondes. En Python, FastAPI décrit les données attendues avec des classes Pydantic : une requête incomplète ou hors bornes est refusée avec un message clair, avant même d’atteindre le modèle. En R, plumber transforme des fonctions annotées par des commentaires #* en routes de l’API. Les deux génèrent une documentation interactive où l’on peut tester l’API depuis le navigateur.',
        'when_to_use' => [
            'Une application ou un autre service doit obtenir des prédictions à la demande, une à la fois ou par petits lots.',
            'Plusieurs équipes, dans des langages différents, doivent utiliser le même modèle sans réécrire son code.',
            'Vous voulez séparer le modèle du reste de l’application pour le mettre à jour sans toucher à celle-ci.',
        ],
        'when_to_avoid' => [
            'Les prédictions se calculent une fois par jour sur toute une table : un script planifié qui écrit les résultats dans la base est plus simple qu’un serveur permanent.',
            'Il faut juste montrer le modèle à des personnes : une application de démonstration Streamlit ou Shiny suffit.',
            'L’API serait exposée sur Internet sans authentification, sans limite de débit ni HTTPS : ajoutez ces protections ou gardez-la sur un réseau interne.',
        ],
        'result_reading' => 'Au lancement, uvicorn affiche l’adresse d’écoute (http://127.0.0.1:8000) et la mention que le démarrage est terminé ; plumber affiche de même l’adresse et celle de la documentation. Un appel à /sante renvoie {"statut": "ok"}. Un appel à /predire avec les huit variables renvoie un JSON d’une ou deux clés, par exemple valeur_mediane suivie d’un nombre entre 0,15 et 5 : multipliez par 100 000 pour obtenir des dollars. Avec FastAPI, une variable manquante ou une latitude hors de la Californie donne une réponse 422 qui nomme le champ fautif ; avec plumber, la version proposée renvoie une réponse 400 et un message d’erreur. Une réponse 500 signale une erreur dans le code du serveur : lisez alors le journal affiché dans le terminal.',
        'report_sentence' => null,
        'common_errors' => [
            'Charger le modèle à l’intérieur de la fonction de prédiction : il est relu à chaque requête et l’API devient très lente.',
            'Construire le tableau d’entrée avec des colonnes dans un autre ordre ou avec d’autres noms qu’à l’entraînement : la prédiction est fausse ou refusée.',
            'Refaire dans l’API une préparation différente de celle de l’entraînement : sauvegardez plutôt un pipeline complet (préparation et modèle) et servez-le tel quel.',
            'Ne pas valider les entrées : une valeur absurde produit une prédiction absurde sans aucun avertissement.',
            'Lancer le serveur de développement (--reload) en production : utilisez plusieurs workers et un conteneur.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-mlops', 'objectif-industrialiser', 'etape-deployer', 'outil-fastapi', 'outil-scikit-learn', 'outil-plumber', 'outil-ranger'],
        'variants' => [
            [
                'slug' => 'python-fastapi',
                'language' => 'python',
                'libraries' => ['fastapi', 'pydantic', 'uvicorn', 'pandas', 'joblib', 'scikit-learn'],
                'target_versions' => ['Python 3.12', 'FastAPI 0.115', 'Pydantic 2.10', 'uvicorn 0.34', 'scikit-learn 1.5'],
                'executed' => false,
                'code' => <<<'PY'
"""API de prédiction du prix des logements (fichier api.py)."""
import joblib
import pandas as pd
from fastapi import FastAPI
from pydantic import BaseModel, Field

modele = joblib.load("models/modele_rf.joblib")   # chargé une seule fois, au démarrage
app = FastAPI(title="Prix des logements californiens", version="1.0.0")


class Logement(BaseModel):
    """Les 8 variables d'entrée, dans l'ordre de l'entraînement, avec leurs bornes."""
    revenu_median: float = Field(gt=0, le=20)
    age_median_logement: float = Field(ge=0, le=100)
    pieces_moyennes: float = Field(gt=0)
    chambres_moyennes: float = Field(gt=0)
    population: float = Field(ge=0)
    occupants_moyens: float = Field(gt=0)
    latitude: float = Field(ge=32, le=42)
    longitude: float = Field(ge=-125, le=-114)


class Prediction(BaseModel):
    valeur_mediane: float
    version_modele: str


@app.get("/sante")
def sante() -> dict:
    return {"statut": "ok"}


@app.post("/predire", response_model=Prediction)
def predire(logement: Logement) -> Prediction:
    ligne = pd.DataFrame([logement.model_dump()])
    valeur = float(modele.predict(ligne)[0])
    return Prediction(valeur_mediane=round(valeur, 3), version_modele=app.version)


# Lancer le serveur : uvicorn api:app --host 127.0.0.1 --port 8000
# Documentation interactive : http://127.0.0.1:8000/docs
# Tester : curl -X POST http://127.0.0.1:8000/predire -H "Content-Type: application/json" \
#   -d '{"revenu_median": 8.3, "age_median_logement": 41, "pieces_moyennes": 6.98, "chambres_moyennes": 1.02, "population": 322, "occupants_moyens": 2.56, "latitude": 37.88, "longitude": -122.23}'
PY,
                'explanations' => [
                    ['title' => 'Imports', 'explanation' => 'FastAPI construit l’application web ; Pydantic (BaseModel, Field) décrit et valide les données échangées ; joblib recharge le modèle sauvegardé par le script d’entraînement.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Charger le modèle et créer l’application', 'explanation' => 'Le modèle est chargé au niveau du module, donc une seule fois quand le serveur démarre. FastAPI(...) crée l’application ; le titre et la version apparaissent dans la documentation générée.', 'line_start' => 7, 'line_end' => 8],
                    ['title' => 'Décrire l’entrée attendue', 'explanation' => 'La classe Logement liste les huit variables, avec le même nom et dans le même ordre qu’à l’entraînement. Field ajoute des bornes : gt veut dire strictement supérieur, ge supérieur ou égal, le inférieur ou égal. Une requête qui ne respecte pas ce contrat est rejetée automatiquement avec le code 422.', 'line_start' => 11, 'line_end' => 20],
                    ['title' => 'Décrire la réponse', 'explanation' => 'La classe Prediction fixe la forme de la réponse : la valeur prédite et la version du modèle, utile pour savoir quel modèle a répondu quand plusieurs versions se succèdent.', 'line_start' => 23, 'line_end' => 25],
                    ['title' => 'Une route de santé', 'explanation' => '@app.get("/sante") associe la fonction à l’adresse /sante, appelée en GET. Elle ne fait rien d’autre que répondre : les outils de surveillance et Docker l’interrogent pour savoir si le service est vivant.', 'line_start' => 28, 'line_end' => 30],
                    ['title' => 'La route de prédiction', 'explanation' => 'FastAPI lit le JSON reçu, le valide et le transforme en objet Logement. model_dump() le convertit en dictionnaire, dont on fait un DataFrame d’une ligne : les noms de colonnes sont ceux attendus par le modèle. predict renvoie un tableau d’une valeur, convertie en float Python et arrondie.', 'line_start' => 33, 'line_end' => 37],
                    ['title' => 'Lancer et tester', 'explanation' => 'uvicorn est le serveur qui fait tourner l’application : api:app signifie « l’objet app du fichier api.py ». La page /docs permet d’essayer l’API dans le navigateur. La commande curl envoie un quartier en JSON ; l’antislash en fin de ligne poursuit la commande sur la ligne suivante.', 'line_start' => 40, 'line_end' => 43],
                ],
                'parameters' => [
                    ['name' => 'Field(ge=…, le=…)', 'role' => 'Bornes acceptées pour une variable d’entrée.', 'effect_if_increased' => 'Des bornes trop larges laissent passer des valeurs absurdes ; trop étroites, elles refusent des cas réels.', 'starting_value' => 'Le domaine observé dans les données d’entraînement'],
                    ['name' => 'response_model', 'role' => 'Classe qui décrit et filtre la réponse renvoyée.', 'effect_if_increased' => 'Sans elle, la forme de la réponse n’est ni documentée ni contrôlée.', 'starting_value' => 'Prediction'],
                    ['name' => '--host / --port', 'role' => 'Adresse et port sur lesquels uvicorn écoute.', 'effect_if_increased' => '--host 0.0.0.0 rend l’API joignable depuis les autres machines (nécessaire dans Docker).', 'starting_value' => '127.0.0.1 et 8000 en local'],
                ],
            ],
            [
                'slug' => 'r-plumber',
                'language' => 'r',
                'libraries' => ['plumber', 'ranger'],
                'target_versions' => ['R 4.4', 'plumber 1.2', 'ranger 0.17'],
                'executed' => false,
                'code' => <<<'RCODE'
# Fichier plumber.R : chaque fonction annotée par #* devient une route de l'API.
library(plumber)
library(ranger)

modele <- readRDS("models/modele_ranger.rds")   # chargé une seule fois, au démarrage

#* @apiTitle Prix des logements californiens

#* Vérifier que l'API répond
#* @get /sante
#* @serializer unboxedJSON
function() {
  list(statut = "ok")
}

#* Prédire la valeur médiane d'un quartier (centaines de milliers de dollars)
#* @post /predire
#* @serializer unboxedJSON
function(res, revenu_median = NA, age_median_logement = NA, pieces_moyennes = NA,
         chambres_moyennes = NA, population = NA, occupants_moyens = NA,
         latitude = NA, longitude = NA) {
  ligne <- data.frame(
    revenu_median = as.numeric(revenu_median),
    age_median_logement = as.numeric(age_median_logement),
    pieces_moyennes = as.numeric(pieces_moyennes),
    chambres_moyennes = as.numeric(chambres_moyennes),
    population = as.numeric(population),
    occupants_moyens = as.numeric(occupants_moyens),
    latitude = as.numeric(latitude),
    longitude = as.numeric(longitude)
  )
  if (anyNA(ligne)) {
    res$status <- 400
    return(list(erreur = "Les 8 variables doivent être présentes et numériques."))
  }
  valeur <- predict(modele, data = ligne)$predictions
  list(valeur_mediane = round(valeur, 3))
}

# Lancer depuis une console R : plumber::pr("plumber.R") |> plumber::pr_run(port = 8000)
# Documentation interactive : http://127.0.0.1:8000/__docs__/
RCODE,
                'explanations' => [
                    ['title' => 'Charger les packages et le modèle', 'explanation' => 'Le fichier plumber.R est lu une fois au démarrage du serveur : le modèle ranger, sauvegardé avec saveRDS dans la fiche sur les environnements, est donc chargé une seule fois.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Les annotations #*', 'explanation' => 'Les commentaires qui commencent par #* sont lus par plumber. @apiTitle donne le titre de la documentation, @get /sante associe la fonction qui suit à l’adresse /sante. @serializer unboxedJSON renvoie "ok" plutôt que ["ok"] : par défaut, plumber met chaque valeur R dans un tableau JSON.', 'line_start' => 7, 'line_end' => 14],
                    ['title' => 'Les arguments de la route de prédiction', 'explanation' => '@post /predire déclare une route appelée en POST. plumber remplit les arguments de la fonction avec les champs du JSON reçu qui portent le même nom. La valeur par défaut NA permet de repérer un champ manquant au lieu de provoquer une erreur 500. res est la réponse HTTP, que l’on peut modifier.', 'line_start' => 16, 'line_end' => 21],
                    ['title' => 'Construire la ligne à prédire', 'explanation' => 'data.frame crée une ligne avec les huit colonnes du modèle. as.numeric convertit chaque valeur reçue ; un texte non numérique devient NA, ce qui sera détecté juste après.', 'line_start' => 22, 'line_end' => 31],
                    ['title' => 'Valider puis prédire', 'explanation' => 'Si une valeur manque ou n’est pas numérique, on fixe le statut HTTP à 400 (requête incorrecte) et on renvoie un message. Sinon, predict appliqué à un modèle ranger renvoie un objet dont l’élément predictions contient la valeur prédite, arrondie à trois décimales.', 'line_start' => 32, 'line_end' => 38],
                    ['title' => 'Lancer le serveur', 'explanation' => 'pr lit le fichier plumber.R et construit l’API ; pr_run la démarre sur le port 8000. La page __docs__ permet d’essayer les routes dans le navigateur.', 'line_start' => 40, 'line_end' => 41],
                ],
                'parameters' => [
                    ['name' => '@serializer unboxedJSON', 'role' => 'Format de la réponse : JSON sans tableaux autour des valeurs uniques.', 'effect_if_increased' => 'Sans cette annotation, le client reçoit {"valeur_mediane": [2.5]} et doit lire le premier élément.', 'starting_value' => 'unboxedJSON pour des réponses simples'],
                    ['name' => 'res$status', 'role' => 'Code HTTP de la réponse.', 'effect_if_increased' => '400 signale une erreur du client, 500 une erreur du serveur ; un code juste aide les applications appelantes.', 'starting_value' => '400 si une entrée est invalide'],
                    ['name' => 'port', 'role' => 'Port d’écoute du serveur.', 'effect_if_increased' => 'Un autre port évite un conflit si 8000 est déjà utilisé ; dans Docker, ajoutez host = "0.0.0.0".', 'starting_value' => '8000'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'docker-modele',
        'title' => 'Docker pour la data : image, conteneur et Dockerfile d’un modèle',
        'level' => 'intermediaire',
        'summary' => 'Emballer l’API de prédiction, ses librairies et le modèle dans une image Docker, puis la lancer comme conteneur sur n’importe quelle machine avec les mêmes résultats.',
        'principle' => 'Un environnement virtuel fige les librairies Python, mais pas le système : version de Python, bibliothèques système, variables d’environnement. Docker emballe tout cela dans une image, une sorte de modèle de machine figé et léger. Une image se décrit dans un fichier texte, le Dockerfile : on part d’une image de base (ici Python 3.12), on installe les dépendances, on copie le code et le modèle, puis on indique la commande de démarrage. docker build construit l’image couche par couche, et chaque couche est mise en cache pour accélérer les constructions suivantes. docker run lance un conteneur, c’est-à-dire une instance en marche de cette image, isolée du reste de la machine. La même image tourne à l’identique sur votre ordinateur, sur un serveur ou dans le cloud : c’est ce qui en fait l’outil standard du déploiement.',
        'when_to_use' => [
            'Vous déployez une API ou un traitement sur un serveur ou un service cloud qui accepte des conteneurs.',
            'Le projet dépend de bibliothèques système ou d’une version précise de Python difficiles à installer partout.',
            'Vous voulez que l’intégration continue teste et livre exactement ce qui tournera en production.',
        ],
        'when_to_avoid' => [
            'Vous explorez des données sur votre poste : un environnement virtuel est plus simple et plus rapide.',
            'L’entraînement demande un GPU et vous débutez : la configuration GPU de Docker ajoute une difficulté, commencez sans conteneur.',
            'Vous comptez stocker les données dans l’image : elles la rendent énorme et figée. Montez-les plutôt comme volume ou lisez-les depuis un stockage.',
        ],
        'result_reading' => 'docker build affiche chaque étape du Dockerfile (FROM, COPY, RUN…) ; une étape marquée CACHED n’a pas été refaite. docker image ls montre l’image logements-api avec l’étiquette 1.0 et sa taille, de l’ordre de quelques centaines de mégaoctets avec scikit-learn. docker ps doit lister le conteneur api-logements avec l’état Up, puis (healthy) une fois le contrôle de santé réussi, et la correspondance 0.0.0.0:8000->8000/tcp. docker logs affiche les messages d’uvicorn. curl sur /sante renvoie {"statut":"ok"}. Si le conteneur s’arrête aussitôt, docker logs montre l’erreur : le plus souvent un fichier modèle absent ou une version de scikit-learn différente de celle de l’entraînement.',
        'report_sentence' => null,
        'common_errors' => [
            'Installer dans l’image une autre version de scikit-learn que celle de l’entraînement : le modèle se charge mal ou avec des avertissements. Utilisez le même requirements.txt.',
            'Copier tout le dossier (COPY . .) avant d’installer les dépendances : la moindre modification du code relance toute l’installation. Copiez requirements.txt d’abord.',
            'Lancer uvicorn sur 127.0.0.1 dans le conteneur : l’API n’est pas joignable depuis l’extérieur. Il faut --host 0.0.0.0.',
            'Mettre des mots de passe ou des clés dans le Dockerfile : ils restent lisibles dans l’image. Passez-les au lancement avec des variables d’environnement ou des secrets.',
            'Oublier .dockerignore : le dossier .venv ou les données partent dans le contexte de construction, qui devient très lent.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-mlops', 'objectif-industrialiser', 'etape-deployer', 'outil-docker', 'outil-fastapi'],
        'variants' => [
            [
                'slug' => 'dockerfile-docker',
                'language' => 'dockerfile',
                'libraries' => ['Docker'],
                'target_versions' => ['Docker 27', 'python:3.12-slim'],
                'executed' => false,
                'code' => <<<'DOCKER'
# Image de base officielle : Python 3.12 en version allégée (slim).
FROM python:3.12-slim

# Pas de fichiers .pyc, et des journaux affichés sans délai.
ENV PYTHONDONTWRITEBYTECODE=1 \
    PYTHONUNBUFFERED=1

# Dossier de travail à l'intérieur de l'image.
WORKDIR /app

# Dépendances d'abord : cette couche reste en cache tant que requirements.txt ne change pas.
COPY requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

# Puis le code de l'API et le modèle entraîné.
COPY api.py .
COPY models/modele_rf.joblib models/modele_rf.joblib

# Un utilisateur sans droits d'administration, par sécurité.
RUN useradd --create-home appli
USER appli

# Port écouté, contrôle de santé et commande de démarrage.
EXPOSE 8000
HEALTHCHECK --interval=30s --timeout=5s \
  CMD python -c "import urllib.request; urllib.request.urlopen('http://127.0.0.1:8000/sante')"
CMD ["uvicorn", "api:app", "--host", "0.0.0.0", "--port", "8000"]
DOCKER,
                'explanations' => [
                    ['title' => 'L’image de base', 'explanation' => 'FROM choisit l’image de départ, téléchargée depuis Docker Hub. python:3.12-slim contient un système Debian réduit et Python 3.12 : l’étiquette fixe la version de Python, ce qu’un environnement virtuel ne fait pas.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Variables d’environnement et dossier de travail', 'explanation' => 'ENV fixe des variables pour tout le conteneur : Python n’écrit pas de fichiers compilés .pyc et affiche ses messages immédiatement, ce qui rend docker logs lisible en direct. L’antislash poursuit l’instruction sur la ligne suivante. WORKDIR crée le dossier /app et s’y place pour les instructions suivantes.', 'line_start' => 4, 'line_end' => 9],
                    ['title' => 'Installer les dépendances', 'explanation' => 'On copie d’abord le seul fichier requirements.txt, puis on installe. Docker met chaque instruction en cache : tant que ce fichier ne change pas, la longue installation n’est pas refaite, même si le code change. --no-cache-dir évite de garder les téléchargements de pip dans l’image.', 'line_start' => 11, 'line_end' => 13],
                    ['title' => 'Copier le code et le modèle', 'explanation' => 'COPY copie depuis le dossier du projet vers l’image. On ne copie que ce qui sert à l’API : le fichier api.py et le modèle entraîné, au même chemin relatif que celui lu par le code.', 'line_start' => 15, 'line_end' => 17],
                    ['title' => 'Ne pas tourner en administrateur', 'explanation' => 'Par défaut, un conteneur tourne avec l’utilisateur root. useradd crée un utilisateur ordinaire et USER bascule sur lui : si l’API était compromise, l’attaquant aurait moins de droits.', 'line_start' => 19, 'line_end' => 21],
                    ['title' => 'Démarrer l’API', 'explanation' => 'EXPOSE documente le port utilisé. HEALTHCHECK appelle /sante toutes les 30 secondes avec la librairie standard de Python : Docker marque le conteneur healthy ou unhealthy. CMD donne la commande lancée au démarrage du conteneur, en liste JSON ; --host 0.0.0.0 rend l’API joignable depuis l’extérieur du conteneur.', 'line_start' => 23, 'line_end' => 27],
                ],
                'parameters' => [
                    ['name' => 'FROM (étiquette)', 'role' => 'Image et version de départ.', 'effect_if_increased' => 'python:3.12 (sans slim) est plus complète mais bien plus lourde ; latest change sans prévenir, à éviter.', 'starting_value' => 'python:3.12-slim'],
                    ['name' => '--no-cache-dir', 'role' => 'Empêche pip de garder ses fichiers téléchargés.', 'effect_if_increased' => 'Sans cette option, l’image garde des dizaines de mégaoctets inutiles.', 'starting_value' => 'Toujours dans un Dockerfile'],
                    ['name' => 'HEALTHCHECK --interval', 'role' => 'Fréquence du contrôle de santé.', 'effect_if_increased' => 'Un intervalle plus long détecte une panne plus tard ; plus court, il charge un peu le service.', 'starting_value' => '30s'],
                ],
            ],
            [
                'slug' => 'bash-docker',
                'language' => 'bash',
                'libraries' => ['Docker'],
                'target_versions' => ['Docker 27', 'Bash 5.2'],
                'executed' => false,
                'code' => <<<'BASH'
# 0. Fichier requirements.txt : mêmes versions que l'environnement d'entraînement.
printf '%s\n' fastapi==0.115.6 uvicorn==0.34.0 pandas==2.2.3 scikit-learn==1.5.2 joblib==1.4.2 > requirements.txt

# .dockerignore : ce qui ne doit pas être envoyé à Docker pendant la construction.
printf '%s\n' .git/ .venv/ data/ mlruns/ notebooks/ __pycache__/ > .dockerignore

# 1. Construire l'image à partir du Dockerfile du dossier courant (le point final).
docker build -t logements-api:1.0 .
docker image ls logements-api

# 2. Lancer un conteneur en arrière-plan : port 8000 de la machine vers 8000 du conteneur.
docker run -d --name api-logements -p 8000:8000 logements-api:1.0

# 3. Vérifier qu'il tourne, lire ses journaux, appeler l'API.
docker ps
docker logs api-logements
curl http://127.0.0.1:8000/sante

# 4. Ouvrir un terminal dans le conteneur pour l'inspecter (exit pour sortir).
docker exec -it api-logements bash

# 5. Arrêter et supprimer le conteneur (l'image, elle, reste disponible).
docker stop api-logements
docker rm api-logements

# 6. Publier l'image dans un registre pour la déployer ailleurs.
docker tag logements-api:1.0 ghcr.io/mon-equipe/logements-api:1.0
docker login ghcr.io
docker push ghcr.io/mon-equipe/logements-api:1.0
BASH,
                'explanations' => [
                    ['title' => 'Préparer les fichiers', 'explanation' => 'requirements.txt liste les librairies de l’API avec des versions exactes, en particulier la même version de scikit-learn qu’à l’entraînement. .dockerignore exclut du contexte de construction tout ce que l’image n’utilise pas : historique Git, environnement virtuel, données, runs MLflow.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Construire l’image', 'explanation' => 'docker build lit le Dockerfile du dossier indiqué (le point désigne le dossier courant) et construit l’image. -t lui donne un nom et une étiquette de version (nom:étiquette). docker image ls vérifie qu’elle existe et donne sa taille.', 'line_start' => 7, 'line_end' => 9],
                    ['title' => 'Lancer un conteneur', 'explanation' => 'docker run crée et démarre un conteneur à partir de l’image. -d le lance en arrière-plan, --name lui donne un nom facile à utiliser, -p 8000:8000 relie le port 8000 de votre machine au port 8000 du conteneur.', 'line_start' => 11, 'line_end' => 12],
                    ['title' => 'Vérifier', 'explanation' => 'docker ps liste les conteneurs en marche, avec leur état de santé. docker logs affiche ce que l’application a écrit (ici les messages d’uvicorn). curl appelle la route de santé depuis votre machine, à travers le port publié.', 'line_start' => 14, 'line_end' => 17],
                    ['title' => 'Inspecter, arrêter, supprimer', 'explanation' => 'docker exec -it ouvre un terminal interactif dans le conteneur en marche, utile pour vérifier qu’un fichier est bien présent. docker stop arrête le conteneur, docker rm le supprime ; l’image reste et peut relancer un conteneur neuf.', 'line_start' => 19, 'line_end' => 24],
                    ['title' => 'Publier l’image', 'explanation' => 'Pour déployer sur un serveur, l’image doit être dans un registre. docker tag lui donne un nom complet qui inclut l’adresse du registre (ici GitHub Container Registry), docker login s’y authentifie et docker push l’envoie. Le serveur fera ensuite docker pull puis docker run.', 'line_start' => 26, 'line_end' => 29],
                ],
                'parameters' => [
                    ['name' => '-t nom:étiquette', 'role' => 'Nom et version de l’image construite.', 'effect_if_increased' => 'Sans étiquette, Docker utilise latest, qu’on ne sait plus relier à une version du modèle.', 'starting_value' => 'logements-api:1.0'],
                    ['name' => '-p machine:conteneur', 'role' => 'Relie un port de votre machine à un port du conteneur.', 'effect_if_increased' => '-p 9000:8000 rend l’API joignable sur le port 9000 de la machine, sans changer le conteneur.', 'starting_value' => '8000:8000'],
                    ['name' => '-d', 'role' => 'Lance le conteneur en arrière-plan.', 'effect_if_increased' => 'Sans -d, le terminal reste attaché au conteneur et Ctrl+C l’arrête.', 'starting_value' => '-d pour un service'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'tests-data-science',
        'title' => 'Tests en data science : pytest, Pandera et testthat',
        'level' => 'intermediaire',
        'summary' => 'Écrire des tests automatiques qui vérifient les données (schéma, plages de valeurs) et le modèle (forme des prédictions, comparaison à une référence) avec pytest et Pandera ou testthat.',
        'principle' => 'Un test automatique est une petite fonction qui vérifie qu’une chose attendue est vraie et qui échoue bruyamment sinon. En data science, on teste trois choses. Les données d’abord : les colonnes attendues sont présentes, les types sont bons, les valeurs restent dans des plages plausibles, la cible n’a pas de valeurs manquantes. Pandera décrit ces règles dans un schéma, et Great Expectations fait de même à plus grande échelle. Le code ensuite : chaque fonction de préparation donne le résultat prévu sur un petit exemple. Le modèle enfin : il renvoie une prédiction finie par ligne et fait mieux qu’une référence naïve, comme la moyenne. pytest en Python et testthat en R trouvent et lancent ces tests d’une seule commande, puis affichent lesquels ont échoué. Lancés à chaque modification, ils repèrent une régression avant qu’elle n’atteigne la production.',
        'when_to_use' => [
            'Les données sont rechargées régulièrement depuis une source qui peut changer (nouvelle colonne, unité différente, valeurs manquantes).',
            'Plusieurs personnes modifient le code de préparation ou d’entraînement.',
            'Vous mettez en place une intégration continue : les tests sont ce qu’elle exécute.',
        ],
        'when_to_avoid' => [
            'Un test ne remplace pas l’évaluation du modèle : il vérifie un minimum garanti, pas la meilleure performance possible.',
            'Évitez d’exiger un score exact (MAE == 0,327) : la moindre mise à jour d’une librairie ferait échouer le test. Testez un seuil ou une comparaison.',
            'Évitez les tests qui entraînent un gros modèle sur toutes les données : ils deviennent trop lents pour être lancés souvent. Réduisez la taille ou le nombre d’arbres.',
        ],
        'result_reading' => 'pytest -v affiche une ligne par test, avec PASSED ou FAILED, puis un résumé comme « 3 passed ». Le test du schéma échoue si une colonne manque ou si une valeur sort des plages ; avec lazy=True, Pandera liste toutes les erreurs dans un tableau (colonne, règle, valeur fautive) au lieu de s’arrêter à la première. Le deuxième test doit passer : il vérifie que le schéma attrape bien une latitude impossible. Le troisième compare la MAE du modèle à celle de la moyenne ; sur ces données, l’écart est large, donc un échec indique un vrai problème (cible mélangée aux variables, colonnes décalées). Côté R, testthat affiche un tableau avec le nombre de tests réussis (OK), échoués (F), avertissements (W) et ignorés (S) ; vous devez lire 0 dans la colonne F.',
        'report_sentence' => null,
        'common_errors' => [
            'Ne tester que le cas qui marche : vérifiez aussi qu’une donnée invalide est bien refusée, sinon un test qui ne contrôle rien passe toujours.',
            'Écrire des tests qui dépendent de l’aléatoire sans graine : ils échouent une fois sur dix et on finit par les ignorer.',
            'Comparer des nombres à virgule avec == : utilisez pytest.approx ou expect_equal, qui tolèrent les petites erreurs d’arrondi.',
            'Lancer les tests depuis un autre dossier que prévu : les chemins relatifs vers les données ne sont plus trouvés.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-mlops', 'objectif-industrialiser', 'etape-evaluer', 'etape-deployer', 'outil-pytest', 'outil-pandera', 'outil-scikit-learn', 'outil-testthat', 'outil-ranger'],
        'variants' => [
            [
                'slug' => 'python-pytest-pandera',
                'language' => 'python',
                'libraries' => ['pytest', 'pandera', 'pandas', 'numpy', 'scikit-learn'],
                'target_versions' => ['Python 3.12', 'pytest 8.3', 'pandera 0.24', 'pandas 2.2', 'scikit-learn 1.5'],
                'executed' => false,
                'code' => <<<'PY'
"""Tests du projet (fichier tests/test_logements.py), lancés avec : pytest -v"""
import numpy as np
import pandas as pd
import pandera.pandas as pa
import pytest
from pandera.errors import SchemaErrors
from sklearn.ensemble import RandomForestRegressor
from sklearn.metrics import mean_absolute_error
from sklearn.model_selection import train_test_split

SCHEMA = pa.DataFrameSchema(
    {
        "revenu_median": pa.Column(float, pa.Check.in_range(0, 20)),
        "age_median_logement": pa.Column(float, pa.Check.ge(0)),
        "population": pa.Column(float, pa.Check.ge(0)),
        "latitude": pa.Column(float, pa.Check.in_range(32, 42)),
        "longitude": pa.Column(float, pa.Check.in_range(-125, -114)),
        "valeur_mediane": pa.Column(float, pa.Check.gt(0), nullable=False),
    },
    coerce=True,
)


@pytest.fixture(scope="module")
def donnees() -> pd.DataFrame:
    return pd.read_csv("data/raw/logements_californie.csv")


def test_les_donnees_respectent_le_schema(donnees):
    SCHEMA.validate(donnees, lazy=True)


def test_le_schema_detecte_une_latitude_impossible(donnees):
    abime = donnees.head(5).copy()
    abime.loc[0, "latitude"] = 99.0
    with pytest.raises(SchemaErrors):
        SCHEMA.validate(abime, lazy=True)


def test_le_modele_fait_mieux_que_la_moyenne(donnees):
    X, y = donnees.drop(columns="valeur_mediane"), donnees["valeur_mediane"]
    X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)
    modele = RandomForestRegressor(n_estimators=30, max_depth=8, random_state=42).fit(X_train, y_train)
    pred = modele.predict(X_test)
    assert pred.shape == (len(X_test),)
    assert np.isfinite(pred).all()
    reference = np.full(len(y_test), y_train.mean())
    assert mean_absolute_error(y_test, pred) < mean_absolute_error(y_test, reference)
PY,
                'explanations' => [
                    ['title' => 'Imports', 'explanation' => 'pytest lance les tests ; pandera.pandas fournit les schémas pour les DataFrames pandas (avant la version 0.24, on écrivait import pandera as pa). SchemaErrors est l’exception levée quand la validation échoue en mode lazy.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Le schéma des données', 'explanation' => 'DataFrameSchema décrit les colonnes attendues : leur type (float), et des contrôles (Check) comme in_range (entre deux bornes), ge (supérieur ou égal) ou gt (strictement supérieur). nullable=False interdit les valeurs manquantes. coerce=True convertit d’abord les colonnes au type demandé, par exemple un âge lu comme entier. Les colonnes non citées sont acceptées sans contrôle.', 'line_start' => 11, 'line_end' => 21],
                    ['title' => 'Une fixture pour partager les données', 'explanation' => 'Une fixture est une fonction qui prépare un objet pour les tests : pytest la repère grâce au décorateur et la passe à tout test qui a un argument du même nom (donnees). scope="module" lit le CSV une seule fois pour tous les tests du fichier.', 'line_start' => 24, 'line_end' => 26],
                    ['title' => 'Tester les données', 'explanation' => 'pytest exécute toute fonction dont le nom commence par test_. Le premier test valide le fichier complet : il échoue si une règle est violée. Le second abîme volontairement une ligne (latitude 99) et vérifie, avec pytest.raises, que le schéma lève bien une erreur : on teste ainsi que le contrôle fonctionne.', 'line_start' => 29, 'line_end' => 37],
                    ['title' => 'Tester le modèle', 'explanation' => 'Une petite forêt (30 arbres, profondeur 8) suffit et reste rapide. Les assert vérifient que la prédiction a une valeur par ligne de test, qu’aucune n’est infinie ou manquante, et que la MAE du modèle est inférieure à celle d’une prédiction constante égale à la moyenne. Un assert faux fait échouer le test avec le détail des valeurs comparées.', 'line_start' => 40, 'line_end' => 48],
                ],
                'parameters' => [
                    ['name' => 'lazy=True', 'role' => 'Collecte toutes les erreurs de validation avant d’échouer.', 'effect_if_increased' => 'Avec lazy=False (défaut), Pandera s’arrête à la première erreur et lève SchemaError au singulier.', 'starting_value' => 'True pour un diagnostic complet'],
                    ['name' => 'coerce', 'role' => 'Convertit les colonnes au type déclaré avant de les contrôler.', 'effect_if_increased' => 'Sans conversion, une colonne entière déclarée float fait échouer la validation.', 'starting_value' => 'True'],
                    ['name' => 'scope (fixture)', 'role' => 'Durée de vie de l’objet préparé par la fixture.', 'effect_if_increased' => '"function" (défaut) relit le CSV pour chaque test ; "session" le lit une fois pour tous les fichiers de tests.', 'starting_value' => '"module"'],
                    ['name' => 'n_estimators, max_depth', 'role' => 'Taille de la forêt utilisée dans le test.', 'effect_if_increased' => 'Une forêt plus grande rend le test plus lent sans le rendre plus utile.', 'starting_value' => '30 arbres, profondeur 8'],
                ],
            ],
            [
                'slug' => 'r-testthat',
                'language' => 'r',
                'libraries' => ['testthat', 'ranger'],
                'target_versions' => ['R 4.4', 'testthat 3.2', 'ranger 0.17'],
                'executed' => false,
                'code' => <<<'RCODE'
# Fichier tests/testthat/test-logements.R, lancé depuis la racine du projet avec :
# testthat::test_dir("tests/testthat")
library(testthat)
library(ranger)

# test_dir() exécute les tests depuis leur dossier : on remonte de deux niveaux.
logements <- read.csv(file.path("..", "..", "data", "raw", "logements_californie.csv"))

test_that("les données ont les colonnes et les plages attendues", {
  attendues <- c("revenu_median", "age_median_logement", "pieces_moyennes", "chambres_moyennes",
                 "population", "occupants_moyens", "latitude", "longitude", "valeur_mediane")
  expect_setequal(names(logements), attendues)
  expect_false(anyNA(logements$valeur_mediane))
  expect_true(all(logements$latitude >= 32 & logements$latitude <= 42))
  expect_gt(min(logements$valeur_mediane), 0)
})

test_that("le modèle prédit une valeur finie par ligne et bat la moyenne", {
  set.seed(42)
  idx <- sample(nrow(logements), size = round(0.8 * nrow(logements)))
  train <- logements[idx, ]
  test <- logements[-idx, ]
  modele <- ranger(valeur_mediane ~ ., data = train, num.trees = 50, seed = 42)
  pred <- predict(modele, data = test)$predictions
  expect_length(pred, nrow(test))
  expect_true(all(is.finite(pred)))
  mae_modele <- mean(abs(pred - test$valeur_mediane))
  mae_moyenne <- mean(abs(mean(train$valeur_mediane) - test$valeur_mediane))
  expect_lt(mae_modele, mae_moyenne)
})
RCODE,
                'explanations' => [
                    ['title' => 'Organisation et chargement', 'explanation' => 'testthat range les tests dans tests/testthat, dans des fichiers qui commencent par test-. test_dir les exécute tous en se plaçant dans ce dossier ; le chemin vers les données remonte donc de deux niveaux avec file.path("..", "..", …), qui fonctionne sous Windows comme sous Linux.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Tester les données', 'explanation' => 'test_that regroupe des vérifications sous une description lisible. expect_setequal compare les noms de colonnes sans tenir compte de l’ordre, expect_false et expect_true vérifient une condition, expect_gt qu’une valeur dépasse un seuil. Le premier expect qui échoue est signalé avec la valeur obtenue.', 'line_start' => 9, 'line_end' => 16],
                    ['title' => 'Entraîner un petit modèle', 'explanation' => 'set.seed fixe le tirage des lignes d’entraînement : le test donne le même résultat à chaque exécution. On garde 80 % des quartiers pour l’entraînement, puis on entraîne une forêt ranger de 50 arbres, assez petite pour que le test reste rapide.', 'line_start' => 18, 'line_end' => 24],
                    ['title' => 'Vérifier les prédictions', 'explanation' => 'expect_length vérifie qu’il y a une prédiction par ligne de test, is.finite qu’aucune n’est infinie ni manquante. Enfin, expect_lt (less than, inférieur à) vérifie que la MAE du modèle est plus petite que celle d’une prédiction constante égale à la moyenne d’entraînement.', 'line_start' => 25, 'line_end' => 30],
                ],
                'parameters' => [
                    ['name' => 'num.trees', 'role' => 'Nombre d’arbres de la forêt de test.', 'effect_if_increased' => 'Plus d’arbres ralentit les tests sans changer leur conclusion.', 'starting_value' => '50'],
                    ['name' => 'set.seed / seed', 'role' => 'Graines du tirage des lignes et de ranger.', 'effect_if_increased' => 'Sans graine, le test peut passer ou échouer selon le tirage.', 'starting_value' => '42'],
                    ['name' => 'expect_lt', 'role' => 'Vérifie qu’une valeur est strictement inférieure à une autre.', 'effect_if_increased' => 'Une exigence plus forte (mae_modele < 0.5 * mae_moyenne) détecte une dégradation plus fine.', 'starting_value' => 'Comparaison à la moyenne'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'ci-cd-github-actions',
        'title' => 'CI/CD avec GitHub Actions : automatiser tests et livraison du modèle',
        'level' => 'avance',
        'summary' => 'Faire lancer les tests à chaque modification du code, puis construire et publier l’image Docker de l’API quand tout passe, avec un workflow GitHub Actions.',
        'principle' => 'L’intégration continue (CI, continuous integration) consiste à lancer automatiquement les tests à chaque modification envoyée sur le dépôt, sur une machine propre. La livraison continue (CD, continuous delivery) prolonge ce travail : si les tests passent sur la branche principale, une nouvelle version livrable est fabriquée et publiée, ici l’image Docker de l’API. Avec GitHub Actions, ce travail se décrit dans un fichier YAML rangé dans .github/workflows : des déclencheurs (on), puis des jobs, chacun exécuté sur une machine virtuelle neuve et composé d’étapes (steps). Une étape est soit une commande (run), soit une action toute faite (uses), comme actions/checkout qui récupère le code. needs ordonne les jobs : l’image n’est construite que si les tests ont réussi. Les mots de passe et les clés ne sont jamais écrits dans le fichier : ils sont stockés comme secrets du dépôt et lus avec la syntaxe ${{ secrets.NOM }}.',
        'when_to_use' => [
            'Plusieurs personnes modifient le projet et vous voulez qu’aucune modification n’arrive sur main sans que les tests passent.',
            'Vous voulez que chaque version publiée du modèle soit construite de la même façon, sans manipulation à la main.',
            'Le projet a déjà des tests et un Dockerfile : la CI/CD est l’étape qui les relie.',
        ],
        'when_to_avoid' => [
            'Le projet n’a encore aucun test : la CI n’aurait rien à vérifier. Écrivez d’abord quelques tests.',
            'L’entraînement complet prend des heures ou demande un GPU : les machines gratuites de GitHub ne conviennent pas. Lancez-le sur votre propre infrastructure ou un runner dédié.',
            'Les données sont confidentielles et ne doivent pas sortir de votre réseau : utilisez un runner auto-hébergé plutôt que les machines de GitHub.',
        ],
        'result_reading' => 'Dans l’onglet Actions du dépôt, chaque push ou pull request crée une exécution du workflow « CI modèle logements ». Le job tests apparaît avec une coche verte si toutes les étapes réussissent, une croix rouge sinon ; en cliquant sur l’étape en échec, vous lisez la sortie de pytest comme dans votre terminal. Sur une pull request, seul le job tests tourne et le job image est marqué ignoré (skipped) : c’est voulu. Après fusion dans main, le job image s’exécute à son tour et l’image apparaît dans l’onglet Packages, étiquetée par l’identifiant du commit. Côté terminal, gh run list affiche les dernières exécutions avec leur statut, et gh run view --log-failed n’affiche que les journaux des étapes en échec.',
        'report_sentence' => null,
        'common_errors' => [
            'Écrire un mot de passe ou une clé dans le YAML : il devient visible par tous ceux qui lisent le dépôt. Utilisez les secrets.',
            'Oublier que la machine de CI part de zéro : les données et le modèle ignorés par Git n’y sont pas. Il faut les récupérer (dvc pull) depuis un stockage accessible.',
            'Utiliser une adresse d’image avec des majuscules : le registre ghcr.io exige un nom en minuscules, alors que le nom du dépôt peut en contenir.',
            'Mal indenter le YAML : un décalage d’un espace change la structure et le workflow est refusé. Vérifiez l’onglet Actions après chaque modification.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-mlops', 'objectif-industrialiser', 'etape-deployer', 'outil-github-actions', 'outil-git', 'outil-docker', 'outil-dvc'],
        'variants' => [
            [
                'slug' => 'bash-github-actions',
                'language' => 'bash',
                'libraries' => ['GitHub Actions'],
                'target_versions' => ['GitHub Actions (ubuntu-latest)', 'actions/checkout v4', 'actions/setup-python v5', 'docker/build-push-action v6'],
                'executed' => false,
                'code' => <<<'YAML'
# Contenu du fichier .github/workflows/ci.yml (format YAML, lu par GitHub).
name: CI modèle logements

on:
  push:
    branches: [main]
  pull_request:
    branches: [main]

env:
  AWS_ACCESS_KEY_ID: ${{ secrets.AWS_ACCESS_KEY_ID }}
  AWS_SECRET_ACCESS_KEY: ${{ secrets.AWS_SECRET_ACCESS_KEY }}

jobs:
  tests:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4
      - uses: actions/setup-python@v5
        with:
          python-version: "3.12"
          cache: pip
      - name: Installer les dépendances
        run: pip install -r requirements.txt -r requirements-dev.txt
      - name: Récupérer les données suivies par DVC
        run: dvc pull data/raw/logements_californie.csv
      - name: Lancer les tests
        run: pytest -v

  image:
    needs: tests
    if: github.event_name == 'push' && github.ref == 'refs/heads/main'
    runs-on: ubuntu-latest
    permissions:
      contents: read
      packages: write
    steps:
      - uses: actions/checkout@v4
      - name: Récupérer le modèle suivi par DVC
        run: pip install "dvc[s3]" && dvc pull models/modele_rf.joblib
      - uses: docker/login-action@v3
        with:
          registry: ghcr.io
          username: ${{ github.actor }}
          password: ${{ secrets.GITHUB_TOKEN }}
      - uses: docker/build-push-action@v6
        with:
          context: .
          push: true
          tags: ghcr.io/mon-equipe/logements-api:${{ github.sha }}
YAML,
                'explanations' => [
                    ['title' => 'Nom et déclencheurs', 'explanation' => 'Le fichier doit se trouver dans .github/workflows pour que GitHub le lise. name est le nom affiché dans l’onglet Actions. on liste les déclencheurs : un push sur main et toute pull request qui vise main.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Variables communes', 'explanation' => 'Le bloc env définit des variables d’environnement pour tous les jobs. Les identifiants du stockage S3 de DVC sont lus dans les secrets du dépôt avec ${{ secrets.NOM }} : ils n’apparaissent jamais en clair, ni dans le fichier ni dans les journaux.', 'line_start' => 10, 'line_end' => 12],
                    ['title' => 'Le job tests : préparer la machine', 'explanation' => 'runs-on choisit une machine virtuelle Linux neuve. actions/checkout récupère le code du commit, actions/setup-python installe Python 3.12 et garde en cache les paquets pip d’une exécution à l’autre.', 'line_start' => 14, 'line_end' => 22],
                    ['title' => 'Le job tests : installer, récupérer, tester', 'explanation' => 'On installe les dépendances de production et de développement (pytest, pandera, dvc[s3]). dvc pull télécharge le CSV depuis le stockage distant, qui doit donc être accessible depuis Internet (S3 plutôt qu’un dossier partagé). pytest lance les tests ; s’il échoue, le job est rouge et la suite ne s’exécute pas.', 'line_start' => 23, 'line_end' => 28],
                    ['title' => 'Le job image : conditions et droits', 'explanation' => 'needs: tests impose d’attendre la réussite des tests. if limite ce job aux push sur main : une pull request ne publie rien. permissions donne au jeton automatique de GitHub le droit d’écrire dans le registre de paquets, et seulement de lire le code.', 'line_start' => 30, 'line_end' => 36],
                    ['title' => 'Le job image : construire et publier', 'explanation' => 'Après checkout, on récupère avec DVC le modèle entraîné que le Dockerfile copie. docker/login-action se connecte au registre ghcr.io avec le jeton GITHUB_TOKEN, fourni automatiquement. docker/build-push-action construit l’image à partir du Dockerfile et la publie, étiquetée par l’identifiant du commit (github.sha) : chaque image est reliée à une version précise du code.', 'line_start' => 37, 'line_end' => 50],
                ],
                'parameters' => [
                    ['name' => 'on', 'role' => 'Événements qui déclenchent le workflow.', 'effect_if_increased' => 'Ajouter schedule (cron) relance aussi les tests chaque nuit, utile pour détecter une source de données modifiée.', 'starting_value' => 'push et pull_request sur main'],
                    ['name' => 'needs', 'role' => 'Job qui doit réussir avant celui-ci.', 'effect_if_increased' => 'Sans needs, les deux jobs tournent en parallèle et une image peut être publiée malgré des tests en échec.', 'starting_value' => 'needs: tests'],
                    ['name' => 'if', 'role' => 'Condition d’exécution du job.', 'effect_if_increased' => 'Sans condition, chaque pull request publierait une image.', 'starting_value' => 'push sur main seulement'],
                    ['name' => 'tags', 'role' => 'Nom complet et étiquette de l’image publiée.', 'effect_if_increased' => 'Ajouter une seconde étiquette (latest) facilite le déploiement, l’identifiant de commit garde la traçabilité.', 'starting_value' => 'ghcr.io/<propriétaire>/<image>:${{ github.sha }}'],
                ],
            ],
            [
                'slug' => 'bash-gh',
                'language' => 'bash',
                'libraries' => ['git', 'gh'],
                'target_versions' => ['Git 2.47', 'GitHub CLI 2.63'],
                'executed' => false,
                'code' => <<<'BASH'
# 1. Dépendances de développement, installées par le workflow.
printf '%s\n' pytest==8.3.4 "pandera>=0.24" "dvc[s3]>=3.50" > requirements-dev.txt

# 2. Placer le workflow au bon endroit : GitHub ne lit que .github/workflows/.
mkdir -p .github/workflows
mv ci.yml .github/workflows/ci.yml

# 3. Déclarer les secrets du dépôt (la valeur est demandée au clavier, jamais écrite).
gh secret set AWS_ACCESS_KEY_ID
gh secret set AWS_SECRET_ACCESS_KEY

# 4. Travailler sur une branche et ouvrir une pull request : le job tests se lance.
git switch -c ajout-integration-continue
git add .github/workflows/ci.yml requirements-dev.txt tests/
git commit -m "Intégration continue : tests du modèle"
git push -u origin ajout-integration-continue
gh pr create --fill

# 5. Suivre l'exécution depuis le terminal.
gh run list --workflow ci.yml --limit 5
gh run watch
gh run view --log-failed

# 6. Après fusion dans main, le job image publie l'image Docker.
gh pr merge --squash --delete-branch
git switch main && git pull
gh run watch
BASH,
                'explanations' => [
                    ['title' => 'Les dépendances de test', 'explanation' => 'requirements-dev.txt liste les outils utiles aux tests mais inutiles à l’API : pytest, pandera et DVC avec le support de S3. Le workflow les installe en plus de requirements.txt.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Ranger le workflow', 'explanation' => 'GitHub ne cherche les workflows que dans le dossier .github/workflows à la racine du dépôt. Un fichier placé ailleurs est simplement ignoré.', 'line_start' => 4, 'line_end' => 6],
                    ['title' => 'Les secrets', 'explanation' => 'gh secret set enregistre un secret dans les paramètres du dépôt ; la commande demande la valeur au clavier, elle ne reste donc pas dans l’historique du terminal. Le workflow les lit avec ${{ secrets.NOM }}.', 'line_start' => 8, 'line_end' => 10],
                    ['title' => 'Une branche et une pull request', 'explanation' => 'On travaille sur une branche, on enregistre le workflow, les dépendances et les tests, puis on pousse la branche. gh pr create --fill ouvre une pull request avec le message du commit comme titre : c’est ce qui déclenche le job tests.', 'line_start' => 12, 'line_end' => 17],
                    ['title' => 'Suivre les exécutions', 'explanation' => 'gh run list affiche les dernières exécutions du workflow et leur statut. gh run watch suit en direct l’exécution en cours. gh run view --log-failed affiche seulement les journaux des étapes en échec (la commande propose de choisir l’exécution).', 'line_start' => 19, 'line_end' => 22],
                    ['title' => 'Fusionner et livrer', 'explanation' => 'Quand les tests sont verts, gh pr merge fusionne la branche dans main en un seul commit (--squash) et supprime la branche. Ce push sur main déclenche le workflow complet, cette fois avec le job image, que l’on suit avec gh run watch.', 'line_start' => 24, 'line_end' => 27],
                ],
                'parameters' => [
                    ['name' => '--fill', 'role' => 'Remplit titre et description de la pull request à partir des commits.', 'effect_if_increased' => 'Sans --fill, gh pose les questions au clavier.', 'starting_value' => '--fill'],
                    ['name' => '--squash', 'role' => 'Fusionne tous les commits de la branche en un seul sur main.', 'effect_if_increased' => '--merge garde tous les commits intermédiaires dans l’historique de main.', 'starting_value' => '--squash pour un historique lisible'],
                    ['name' => '--limit', 'role' => 'Nombre d’exécutions listées.', 'effect_if_increased' => 'Une valeur plus grande montre un historique plus long.', 'starting_value' => '5'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'surveiller-modele-production',
        'title' => 'Surveiller un modèle en production : dérive des données et des performances',
        'level' => 'avance',
        'summary' => 'Comparer les données reçues en production à celles de référence (PSI, test de Kolmogorov-Smirnov), suivre l’erreur du modèle et décider quand le réentraîner.',
        'principle' => 'Un modèle apprend une relation entre des variables et une cible à un moment donné. En production, le monde continue de changer : les revenus augmentent, de nouveaux quartiers apparaissent, la relation entre revenu et prix évolue. On parle de dérive des données (data drift) quand la distribution des variables d’entrée s’éloigne de celle de la référence, et de dérive de concept quand la relation elle-même change. Pour la détecter, on compare chaque variable entre une période de référence et la période récente. Le PSI (Population Stability Index, indice de stabilité de population) découpe la référence en classes et mesure combien les proportions ont bougé : en dessous de 0,1 la variable est stable, entre 0,1 et 0,25 la dérive est modérée, au-delà elle est forte. Le test de Kolmogorov-Smirnov (KS) mesure l’écart maximal entre les deux fonctions de répartition. Quand la vraie valeur finit par être connue, on suit aussi l’erreur du modèle ; une dérive forte ou une erreur en hausse déclenche un réentraînement sur des données récentes. Des outils comme Evidently produisent ces mêmes indicateurs sous forme de rapports.',
        'when_to_use' => [
            'Un modèle est en production depuis plusieurs semaines et vous devez savoir si ses prédictions restent fiables.',
            'La vraie valeur n’arrive qu’avec retard (prix de vente connu des mois plus tard) : la dérive des entrées est le premier signal disponible.',
            'Vous devez décider quand réentraîner, sur une règle claire plutôt qu’au hasard du calendrier.',
        ],
        'when_to_avoid' => [
            'Ne vous fiez pas aux seules p-valeurs du test KS sur de gros volumes : avec des milliers de lignes, le moindre écart est significatif. Regardez la statistique KS et le PSI.',
            'Une dérive d’entrée n’implique pas toujours une baisse de performance : confirmez avec l’erreur réelle dès qu’elle est disponible avant de tout réentraîner.',
            'Le PSI se calcule mal sur une variable presque constante ou très discrète : peu de classes distinctes, donc des proportions instables. Préférez alors un test du khi-deux sur les modalités.',
        ],
        'result_reading' => 'Le tableau affiche une ligne par variable, triée par PSI décroissant, avec le PSI, la statistique KS, sa p-valeur et un niveau d’alerte. Comme la dérive est simulée sur le revenu médian (+15 %), revenu_median doit arriver en tête avec un PSI nettement supérieur aux autres et une alerte modérée ou forte ; les autres variables, tirées de la même population, doivent rester stables, avec un PSI proche de 0 et une statistique KS faible. La dernière partie affiche la MAE sur la référence puis sur la production : elle augmente en production, car le modèle croit voir des quartiers plus riches et surestime leur valeur. Le message de réentraînement s’affiche si au moins une variable dépasse 0,25 de PSI ou si l’erreur augmente de plus de 20 %. Sans dérive simulée, tous les PSI resteraient sous 0,1 et aucun message ne s’afficherait.',
        'report_sentence' => null,
        'common_errors' => [
            'Choisir comme référence les données d’entraînement elles-mêmes pour mesurer l’erreur : le modèle les connaît, l’erreur de référence est trop optimiste. Gardez un jeu de référence non vu.',
            'Calculer les classes du PSI sur les données récentes au lieu de la référence : l’indice change de sens et les seuils habituels ne s’appliquent plus.',
            'Oublier de remplacer les proportions nulles par une petite valeur : le logarithme d’un zéro rend le PSI infini.',
            'Réentraîner automatiquement à chaque alerte sans vérifier les nouvelles données : une erreur de collecte (unité changée) serait apprise par le modèle.',
        ],
        'program_part' => $partie,
        'visualization' => 'distribution',
        'taxonomies' => ['domaine-mlops', 'objectif-industrialiser', 'objectif-detecter-anomalies', 'etape-evaluer', 'etape-deployer', 'outil-scipy', 'outil-scikit-learn', 'outil-ranger'],
        'variants' => [
            [
                'slug' => 'python-scipy',
                'language' => 'python',
                'libraries' => ['numpy', 'pandas', 'scipy', 'scikit-learn'],
                'target_versions' => ['Python 3.12', 'NumPy 2.1', 'pandas 2.2', 'SciPy 1.14', 'scikit-learn 1.5'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np
import pandas as pd
from scipy.stats import ks_2samp
from sklearn.ensemble import RandomForestRegressor
from sklearn.metrics import mean_absolute_error
from sklearn.model_selection import train_test_split


def psi(reference, actuel, n_classes=10):
    """Population Stability Index, avec des classes tirées des quantiles de la référence."""
    bornes = np.unique(np.quantile(reference, np.linspace(0, 1, n_classes + 1)))
    bornes[0], bornes[-1] = -np.inf, np.inf
    p_ref = np.histogram(reference, bornes)[0] / len(reference)
    p_act = np.histogram(actuel, bornes)[0] / len(actuel)
    p_ref, p_act = np.clip(p_ref, 1e-6, None), np.clip(p_act, 1e-6, None)
    return float(np.sum((p_act - p_ref) * np.log(p_act / p_ref)))


logements = pd.read_csv("logements_californie.csv")
cible = "valeur_mediane"
variables = logements.columns.drop(cible)
entrainement, reste = train_test_split(logements, test_size=0.4, random_state=42)
reference, production = train_test_split(reste, test_size=0.5, random_state=42)
production = production.copy()
production["revenu_median"] *= 1.15          # dérive simulée : revenus en hausse de 15 %

lignes = []
for col in variables:
    ks = ks_2samp(reference[col], production[col])
    lignes.append({"variable": col, "psi": psi(reference[col], production[col]),
                   "ks": ks.statistic, "p_valeur_ks": ks.pvalue})
rapport = pd.DataFrame(lignes).sort_values("psi", ascending=False)
rapport["alerte"] = pd.cut(rapport["psi"], [-np.inf, 0.1, 0.25, np.inf], labels=["stable", "modérée", "forte"])
print(rapport.round(3).to_string(index=False))

modele = RandomForestRegressor(n_estimators=100, random_state=42, n_jobs=-1)
modele.fit(entrainement[variables], entrainement[cible])
mae_ref = mean_absolute_error(reference[cible], modele.predict(reference[variables]))
mae_prod = mean_absolute_error(production[cible], modele.predict(production[variables]))
print(f"MAE référence : {mae_ref:.3f} ; MAE production : {mae_prod:.3f}")
if (rapport["psi"] > 0.25).any() or mae_prod > 1.2 * mae_ref:
    print("Alerte : réentraîner le modèle sur des données récentes.")
PY,
                'explanations' => [
                    ['title' => 'Imports', 'explanation' => 'ks_2samp, de SciPy, compare deux échantillons avec le test de Kolmogorov-Smirnov. Le reste sert à préparer les données, entraîner le modèle et mesurer son erreur.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'La fonction PSI', 'explanation' => 'Les bornes des classes sont les déciles de la référence (np.unique retire les doublons d’une variable discrète) ; les bornes extrêmes deviennent infinies pour accueillir des valeurs nouvelles hors de l’ancienne plage. np.histogram compte les observations par classe, que l’on divise par l’effectif pour obtenir des proportions. clip remplace les zéros par 0,000001 pour éviter un logarithme infini. Le PSI additionne, classe par classe, (p_actuel - p_reference) × ln(p_actuel / p_reference).', 'line_start' => 9, 'line_end' => 16],
                    ['title' => 'Simuler une période de production', 'explanation' => 'Faute de vraies données de production, on coupe le fichier en trois : 60 % pour entraîner, 20 % de référence (données non vues, de la même époque) et 20 % de production. On simule une dérive en augmentant le revenu médian de 15 % en production, sans changer la valeur des logements. En situation réelle, ces trois tableaux viennent de vos journaux de prédictions.', 'line_start' => 19, 'line_end' => 25],
                    ['title' => 'Mesurer la dérive de chaque variable', 'explanation' => 'Pour chaque variable, on calcule le PSI et le test KS entre référence et production. ks.statistic est l’écart maximal entre les deux fonctions de répartition (entre 0 et 1), ks.pvalue sa p-valeur. pd.cut traduit le PSI en niveau d’alerte avec les seuils habituels 0,1 et 0,25. to_string(index=False) affiche le tableau sans numéros de ligne.', 'line_start' => 27, 'line_end' => 34],
                    ['title' => 'Mesurer la dérive de performance', 'explanation' => 'Le modèle est entraîné sur la première partie, puis évalué sur la référence et sur la production, dont on connaît ici la vraie valeur. En production réelle, cette vraie valeur arrive souvent plus tard : on recalcule alors la MAE période par période.', 'line_start' => 36, 'line_end' => 40],
                    ['title' => 'Décider du réentraînement', 'explanation' => 'La règle de décision est écrite noir sur blanc : une variable en dérive forte (PSI > 0,25) ou une erreur qui augmente de plus de 20 % déclenche une alerte. Dans un vrai système, ce message envoie une notification ou lance le pipeline d’entraînement.', 'line_start' => 41, 'line_end' => 42],
                ],
                'parameters' => [
                    ['name' => 'n_classes', 'role' => 'Nombre de classes utilisées pour le PSI.', 'effect_if_increased' => 'Plus de classes rend le PSI plus sensible mais plus instable sur de petits échantillons.', 'starting_value' => '10 (déciles)'],
                    ['name' => 'Seuils du PSI', 'role' => 'Limites entre stable, modérée et forte.', 'effect_if_increased' => 'Des seuils plus hauts déclenchent moins d’alertes, au risque de réagir tard.', 'starting_value' => '0,1 et 0,25'],
                    ['name' => '1.2 * mae_ref', 'role' => 'Hausse d’erreur tolérée avant alerte.', 'effect_if_increased' => 'Un facteur plus grand (1.5) tolère une dégradation plus forte avant de réagir.', 'starting_value' => '1.2 (20 % de hausse)'],
                ],
            ],
            [
                'slug' => 'r-ranger',
                'language' => 'r',
                'libraries' => ['ranger', 'stats'],
                'target_versions' => ['R 4.4', 'ranger 0.17'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(ranger))

# PSI : classes tirées des quantiles de la référence, proportions nulles remplacées.
psi <- function(reference, actuel, n_classes = 10) {
  bornes <- unique(quantile(reference, probs = seq(0, 1, length.out = n_classes + 1)))
  bornes[1] <- -Inf
  bornes[length(bornes)] <- Inf
  p_ref <- pmax(as.numeric(table(cut(reference, bornes))) / length(reference), 1e-6)
  p_act <- pmax(as.numeric(table(cut(actuel, bornes))) / length(actuel), 1e-6)
  sum((p_act - p_ref) * log(p_act / p_ref))
}

logements <- read.csv("logements_californie.csv")
set.seed(42)
groupe <- sample(c("entrainement", "reference", "production"), nrow(logements),
                 replace = TRUE, prob = c(0.6, 0.2, 0.2))
entrainement <- logements[groupe == "entrainement", ]
reference <- logements[groupe == "reference", ]
production <- logements[groupe == "production", ]
production$revenu_median <- production$revenu_median * 1.15   # dérive simulée

variables <- setdiff(names(logements), "valeur_mediane")
rapport <- data.frame(
  variable = variables,
  psi = sapply(variables, function(v) psi(reference[[v]], production[[v]])),
  ks = sapply(variables, function(v) unname(suppressWarnings(ks.test(reference[[v]], production[[v]]))$statistic)),
  row.names = NULL
)
rapport$alerte <- cut(rapport$psi, c(-Inf, 0.1, 0.25, Inf), labels = c("stable", "modérée", "forte"))
print(rapport[order(-rapport$psi), ], digits = 3, row.names = FALSE)

modele <- ranger(valeur_mediane ~ ., data = entrainement, num.trees = 100, seed = 42)
mae <- function(d) mean(abs(predict(modele, data = d)$predictions - d$valeur_mediane))
mae_ref <- mae(reference)
mae_prod <- mae(production)
cat(sprintf("MAE référence : %.3f ; MAE production : %.3f\n", mae_ref, mae_prod))
if (any(rapport$psi > 0.25) || mae_prod > 1.2 * mae_ref) {
  cat("Alerte : réentraîner le modèle sur des données récentes.\n")
}
RCODE,
                'explanations' => [
                    ['title' => 'La fonction PSI', 'explanation' => 'quantile donne les déciles de la référence, unique retire les bornes répétées, et les bornes extrêmes deviennent -Inf et Inf. cut range chaque valeur dans une classe, table compte les effectifs, que l’on divise par la taille de l’échantillon. pmax remplace les proportions nulles par 0,000001 avant le logarithme.', 'line_start' => 1, 'line_end' => 11],
                    ['title' => 'Simuler les trois périodes', 'explanation' => 'Chaque quartier est tiré au hasard dans l’un des trois groupes (60 %, 20 %, 20 %), avec une graine fixe. La production reçoit une dérive simulée : revenus multipliés par 1,15, valeurs des logements inchangées.', 'line_start' => 13, 'line_end' => 20],
                    ['title' => 'Le tableau de dérive', 'explanation' => 'sapply applique le calcul à chaque variable. ks.test compare les deux distributions ; suppressWarnings masque l’avertissement sur les valeurs ex aequo, fréquent avec des données arrondies, et unname retire le nom D de la statistique. cut traduit le PSI en niveau d’alerte, puis le tableau est affiché du PSI le plus fort au plus faible.', 'line_start' => 22, 'line_end' => 30],
                    ['title' => 'La dérive de performance', 'explanation' => 'Une forêt ranger est entraînée sur la première période. La petite fonction mae calcule l’erreur absolue moyenne sur n’importe quel tableau, ce qui évite de répéter le calcul pour la référence et la production.', 'line_start' => 32, 'line_end' => 35],
                    ['title' => 'Afficher et décider', 'explanation' => 'sprintf met en forme les deux erreurs avec trois décimales. La règle de réentraînement est la même qu’en Python : PSI supérieur à 0,25 sur au moins une variable, ou erreur en hausse de plus de 20 %.', 'line_start' => 36, 'line_end' => 39],
                ],
                'parameters' => [
                    ['name' => 'n_classes', 'role' => 'Nombre de classes du PSI.', 'effect_if_increased' => 'Plus de classes rend l’indice plus sensible et plus instable.', 'starting_value' => '10'],
                    ['name' => 'prob (sample)', 'role' => 'Parts des trois périodes simulées.', 'effect_if_increased' => 'Une période de production plus grande rend PSI et MAE plus stables.', 'starting_value' => 'c(0.6, 0.2, 0.2)'],
                    ['name' => 'Seuil 0.25', 'role' => 'PSI au-delà duquel la dérive est jugée forte.', 'effect_if_increased' => 'Un seuil plus haut déclenche moins d’alertes.', 'starting_value' => '0.25'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'pipeline-ml-bout-en-bout',
        'title' => 'Pipelines ML de bout en bout : orchestrer préparation, entraînement et déploiement',
        'level' => 'avance',
        'summary' => 'Enchaîner automatiquement extraction, préparation, entraînement, contrôle de qualité et déploiement du modèle avec un orchestrateur : Prefect en Python, targets en R.',
        'principle' => 'Mettre un modèle en production ne se fait pas une fois pour toutes : il faut régulièrement relire les données, les préparer, réentraîner, vérifier que le nouveau modèle est assez bon, puis le déployer. Un orchestrateur décrit ces étapes comme des tâches reliées entre elles et se charge de les exécuter dans le bon ordre, de relancer une tâche qui échoue, de garder un journal de chaque exécution et de planifier le tout (chaque lundi, par exemple). Prefect décrit les tâches avec des décorateurs Python (@task, @flow) ; Airflow et ZenML suivent la même logique avec d’autres syntaxes. En R, targets construit un graphe de dépendances entre étapes et ne refait que celles dont les entrées ont changé. L’étape de déploiement contient une porte de qualité : si l’erreur du nouveau modèle dépasse un seuil, le pipeline s’arrête et l’ancien modèle reste en place. À ne pas confondre avec le pipeline de préparation de scikit-learn, qui enchaîne des transformations à l’intérieur d’un seul modèle.',
        'when_to_use' => [
            'Le modèle doit être réentraîné régulièrement ou à la suite d’une alerte de dérive.',
            'Le traitement comporte plusieurs étapes longues, et vous voulez ne relancer que celles qui ont échoué ou dont les entrées ont changé.',
            'Plusieurs pipelines tournent dans l’équipe et vous voulez un endroit unique pour suivre leurs exécutions et leurs échecs.',
        ],
        'when_to_avoid' => [
            'Un script unique lancé à la main de temps en temps : une tâche planifiée (cron) suffit.',
            'Les étapes sont des transformations de colonnes à appliquer de la même façon à l’entraînement et à la prédiction : c’est le rôle d’un Pipeline scikit-learn ou d’une recipe, pas d’un orchestrateur.',
            'Vous débutez avec un orchestrateur lourd (Airflow, avec son serveur et sa base) pour un petit projet : Prefect ou targets démarrent sans infrastructure.',
        ],
        'result_reading' => 'En Python, Prefect affiche un journal horodaté : le début de l’exécution du flow pipeline-logements, puis chaque tâche (extraire, preparer, entrainer, deployer) avec l’état Completed, et les deux lignes écrites par print grâce à log_prints. La MAE de validation est habituellement de l’ordre de 0,3, sous le seuil de 0,40 : le modèle est déployé. Si elle dépasse le seuil, la tâche deployer passe à l’état Failed avec le message de l’erreur, le flow aussi, et aucun fichier n’est écrit. En R, tar_make() affiche une ligne par cible construite (dispatched puis completed) ; un second tar_make() sans modification répond que tout est à jour (skipped). tar_read(mae_oob) renvoie l’erreur hors sac (out-of-bag) de la forêt, du même ordre de grandeur.',
        'report_sentence' => null,
        'common_errors' => [
            'Déployer sans porte de qualité : un entraînement sur des données corrompues remplace un bon modèle par un mauvais.',
            'Faire dépendre une étape d’un fichier sans le déclarer : l’orchestrateur ne sait pas qu’il faut la relancer quand ce fichier change.',
            'Mettre de la préparation des données dans le pipeline d’orchestration mais pas dans le modèle sauvegardé : l’API devra la refaire et risque de la faire différemment.',
            'Évaluer la porte de qualité sur les données d’entraînement : l’erreur est trop optimiste et le seuil ne protège de rien.',
        ],
        'program_part' => $partie,
        'visualization' => 'pipeline',
        'taxonomies' => ['domaine-mlops', 'objectif-industrialiser', 'etape-entrainer', 'etape-deployer', 'outil-prefect', 'outil-scikit-learn', 'outil-pandas', 'outil-targets', 'outil-ranger', 'outil-dplyr'],
        'variants' => [
            [
                'slug' => 'python-prefect',
                'language' => 'python',
                'libraries' => ['prefect', 'pandas', 'scikit-learn', 'joblib'],
                'target_versions' => ['Python 3.12', 'Prefect 3.1', 'pandas 2.2', 'scikit-learn 1.5'],
                'executed' => false,
                'code' => <<<'PY'
"""Pipeline d'entraînement orchestré avec Prefect (fichier pipeline.py)."""
from pathlib import Path

import joblib
import pandas as pd
from prefect import flow, task
from sklearn.ensemble import RandomForestRegressor
from sklearn.metrics import mean_absolute_error
from sklearn.model_selection import train_test_split

CIBLE = "valeur_mediane"


@task(retries=2, retry_delay_seconds=30)
def extraire(chemin: str) -> pd.DataFrame:
    return pd.read_csv(chemin)


@task
def preparer(donnees: pd.DataFrame) -> pd.DataFrame:
    donnees = donnees.dropna().drop_duplicates()
    return donnees[donnees[CIBLE] < 5.0]          # valeurs plafonnées à 5 dans la source


@task
def entrainer(donnees: pd.DataFrame, n_estimators: int):
    X, y = donnees.drop(columns=CIBLE), donnees[CIBLE]
    X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)
    modele = RandomForestRegressor(n_estimators=n_estimators, random_state=42, n_jobs=-1)
    modele.fit(X_train, y_train)
    return modele, mean_absolute_error(y_test, modele.predict(X_test))


@task
def deployer(modele, mae: float, seuil_mae: float) -> str:
    if mae > seuil_mae:
        raise ValueError(f"MAE {mae:.3f} au-dessus du seuil {seuil_mae} : modèle non déployé.")
    Path("models").mkdir(exist_ok=True)
    joblib.dump(modele, "models/modele_rf.joblib")
    return "models/modele_rf.joblib"


@flow(name="pipeline-logements", log_prints=True)
def pipeline(chemin: str = "data/raw/logements_californie.csv", n_estimators: int = 200,
             seuil_mae: float = 0.40):
    donnees = preparer(extraire(chemin))
    modele, mae = entrainer(donnees, n_estimators)
    print(f"MAE de validation : {mae:.3f}")
    print(f"Modèle déployé : {deployer(modele, mae, seuil_mae)}")


if __name__ == "__main__":
    pipeline()                                     # une exécution immédiate
    # pipeline.serve(name="hebdomadaire", cron="0 6 * * 1")   # chaque lundi à 6 h
PY,
                'explanations' => [
                    ['title' => 'Imports et constante', 'explanation' => 'prefect fournit deux décorateurs : task pour une étape, flow pour le pipeline qui les enchaîne. La cible est définie une fois, en constante, pour être utilisée par plusieurs tâches.', 'line_start' => 1, 'line_end' => 11],
                    ['title' => 'Extraire et préparer', 'explanation' => '@task transforme une fonction ordinaire en tâche suivie par Prefect. retries=2 relance la lecture jusqu’à deux fois, 30 secondes plus tard, si elle échoue : utile quand la source est un serveur ou un stockage réseau. preparer retire lignes incomplètes et doublons, puis les quartiers dont la valeur est plafonnée à 5 dans la source, qui fausseraient l’apprentissage.', 'line_start' => 14, 'line_end' => 22],
                    ['title' => 'Entraîner et évaluer', 'explanation' => 'La tâche découpe les données, entraîne la forêt et renvoie à la fois le modèle et sa MAE sur le jeu de validation. Une tâche peut renvoyer n’importe quel objet Python, ici un tuple.', 'line_start' => 25, 'line_end' => 31],
                    ['title' => 'Déployer derrière une porte de qualité', 'explanation' => 'Si la MAE dépasse le seuil, la tâche lève une erreur : Prefect la marque en échec, le flow s’arrête et l’ancien modèle n’est pas écrasé. Sinon, le modèle est écrit à l’emplacement lu par l’API. Dans un vrai projet, cette tâche pourrait plutôt enregistrer le modèle dans le registre MLflow ou reconstruire l’image Docker.', 'line_start' => 34, 'line_end' => 40],
                    ['title' => 'Le flow', 'explanation' => '@flow déclare le pipeline. Appeler une tâche à l’intérieur du flow l’exécute et renvoie son résultat ; Prefect note l’ordre, la durée et l’état de chaque tâche. Les paramètres du flow (chemin, nombre d’arbres, seuil) peuvent être changés à chaque exécution. log_prints=True envoie les print dans le journal de Prefect.', 'line_start' => 43, 'line_end' => 49],
                    ['title' => 'Lancer et planifier', 'explanation' => 'pipeline() lance une exécution immédiate. La ligne en commentaire montre la planification : serve garde le programme actif et relance le flow selon l’expression cron (minute, heure, jour du mois, mois, jour de la semaine), ici le lundi à 6 h.', 'line_start' => 52, 'line_end' => 54],
                ],
                'parameters' => [
                    ['name' => 'retries / retry_delay_seconds', 'role' => 'Nombre de nouvelles tentatives d’une tâche en échec et délai entre elles.', 'effect_if_increased' => 'Plus de tentatives absorbent les pannes passagères, mais retardent le signalement d’une vraie panne.', 'starting_value' => '2 tentatives, 30 secondes'],
                    ['name' => 'seuil_mae', 'role' => 'Erreur maximale acceptée pour déployer un nouveau modèle.', 'effect_if_increased' => 'Un seuil plus haut laisse passer des modèles moins bons ; trop bas, aucun modèle n’est jamais déployé.', 'starting_value' => 'Un peu au-dessus de l’erreur du modèle actuel'],
                    ['name' => 'cron', 'role' => 'Fréquence de la planification.', 'effect_if_increased' => '"0 6 * * *" relance chaque jour ; plus fréquent n’a de sens que si les données changent aussi souvent.', 'starting_value' => '"0 6 * * 1" (hebdomadaire)'],
                ],
            ],
            [
                'slug' => 'r-targets',
                'language' => 'r',
                'libraries' => ['targets', 'readr', 'dplyr', 'ranger'],
                'target_versions' => ['R 4.4', 'targets 1.9', 'readr 2.1', 'dplyr 1.1', 'ranger 0.17'],
                'executed' => false,
                'code' => <<<'RCODE'
# Fichier _targets.R à la racine du projet, exécuté par targets::tar_make().
library(targets)
tar_option_set(packages = c("readr", "dplyr", "ranger"))

preparer <- function(donnees) {
  donnees |>
    filter(!is.na(valeur_mediane), valeur_mediane < 5) |>   # valeurs plafonnées à 5
    distinct()
}

entrainer <- function(donnees, n_arbres) {
  ranger(valeur_mediane ~ ., data = donnees, num.trees = n_arbres, seed = 42)
}

deployer <- function(modele, mae, seuil) {
  if (mae > seuil) stop(sprintf("MAE %.3f au-dessus du seuil %.2f : modèle non déployé.", mae, seuil))
  dir.create("models", showWarnings = FALSE)
  saveRDS(modele, "models/modele_ranger.rds")
  "models/modele_ranger.rds"
}

list(
  tar_target(fichier, "data/raw/logements_californie.csv", format = "file"),
  tar_target(brutes, read_csv(fichier, show_col_types = FALSE)),
  tar_target(propres, preparer(brutes)),
  tar_target(modele, entrainer(propres, n_arbres = 200)),
  tar_target(mae_oob, mean(abs(modele$predictions - propres$valeur_mediane))),
  tar_target(fichier_modele, deployer(modele, mae_oob, seuil = 0.40), format = "file")
)

# Dans la console R :
# targets::tar_make()            construit les cibles à refaire, dans l'ordre
# targets::tar_visnetwork()      dessine le graphe des étapes et leur état
# targets::tar_read(mae_oob)     lit le résultat d'une cible
RCODE,
                'explanations' => [
                    ['title' => 'Le fichier _targets.R', 'explanation' => 'targets cherche ce fichier à la racine du projet. tar_option_set liste les packages à charger avant chaque étape : les fonctions de readr, dplyr et ranger s’utilisent donc sans préfixe.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Des fonctions pour chaque étape', 'explanation' => 'Chaque étape est une fonction ordinaire, facile à tester. preparer retire les valeurs manquantes de la cible, les valeurs plafonnées et les doublons. entrainer construit une forêt ranger avec une graine fixe.', 'line_start' => 5, 'line_end' => 13],
                    ['title' => 'La porte de qualité', 'explanation' => 'deployer arrête le pipeline avec stop si l’erreur dépasse le seuil : la cible est en échec et l’ancien modèle reste en place. Sinon, elle sauvegarde le modèle et renvoie le chemin du fichier, comme l’exige le format "file".', 'line_start' => 15, 'line_end' => 20],
                    ['title' => 'Le graphe des cibles', 'explanation' => 'Le fichier se termine par une liste de cibles. Chaque tar_target a un nom et une commande ; targets déduit l’ordre des dépendances des noms utilisés (brutes dépend de fichier, propres de brutes…). format = "file" fait suivre le contenu du fichier : si le CSV change, toutes les cibles en aval sont reconstruites. mae_oob utilise les prédictions hors sac (out-of-bag) de ranger, calculées sur les arbres qui n’ont pas vu chaque ligne.', 'line_start' => 22, 'line_end' => 29],
                    ['title' => 'Lancer et inspecter', 'explanation' => 'tar_make exécute le pipeline dans une session R propre et ne refait que les cibles dont le code ou les entrées ont changé. tar_visnetwork affiche le graphe, avec les cibles à jour et périmées, et tar_read relit le résultat stocké d’une cible.', 'line_start' => 31, 'line_end' => 34],
                ],
                'parameters' => [
                    ['name' => 'format = "file"', 'role' => 'Indique que la cible est un fichier dont le contenu doit être suivi.', 'effect_if_increased' => 'Sans ce format, targets ne voit que le texte du chemin et ignore les modifications du fichier.', 'starting_value' => 'Pour les fichiers lus et écrits'],
                    ['name' => 'seuil', 'role' => 'Erreur maximale acceptée avant de déployer.', 'effect_if_increased' => 'Un seuil plus haut laisse passer des modèles moins bons.', 'starting_value' => '0.40'],
                    ['name' => 'n_arbres', 'role' => 'Nombre d’arbres de la forêt.', 'effect_if_increased' => 'Plus d’arbres stabilise l’erreur hors sac mais allonge la reconstruction.', 'starting_value' => '200'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'application-demo-modele',
        'title' => 'Applications de démo : montrer un modèle avec Streamlit ou Shiny',
        'level' => 'debutant',
        'summary' => 'Construire en quelques dizaines de lignes une page web où l’on règle les caractéristiques d’un quartier et où le modèle affiche sa prédiction, avec Streamlit en Python ou Shiny en R.',
        'principle' => 'Pour faire comprendre un modèle à des personnes qui ne programment pas, rien ne vaut une page où l’on bouge un curseur et où la prédiction change sous leurs yeux. Streamlit et Shiny construisent ce genre de page sans écrire de HTML ni de JavaScript. Avec Streamlit, le script Python est relu de haut en bas à chaque action de l’utilisateur : chaque st.slider affiche un curseur et renvoie sa valeur, que l’on passe directement au modèle. Le modèle est mis en cache avec st.cache_resource pour n’être chargé qu’une fois. Avec Shiny, on décrit séparément l’interface (ui) et la logique (server) ; les sorties se recalculent automatiquement quand une entrée dont elles dépendent change, c’est la programmation réactive. Ces applications servent à montrer et à discuter un modèle, pas à le servir à d’autres programmes : c’est le rôle d’une API.',
        'when_to_use' => [
            'Présenter un modèle à des collègues métier, à un jury ou à un client, et recueillir leurs réactions.',
            'Explorer le comportement du modèle à la main : que se passe-t-il si le revenu double, si l’on change de ville ?',
            'Partager rapidement un prototype sur un service d’hébergement (Streamlit Community Cloud, shinyapps.io, Posit Connect).',
        ],
        'when_to_avoid' => [
            'D’autres programmes doivent obtenir des prédictions : une API FastAPI ou plumber est faite pour cela.',
            'L’application doit gérer beaucoup d’utilisateurs simultanés, des comptes et des droits : un vrai développement web devient nécessaire.',
            'Le modèle est utilisé pour des décisions réelles sur des personnes : une démo ne remplace ni la validation ni l’explication des limites.',
        ],
        'result_reading' => 'streamlit run app.py ouvre le navigateur sur http://localhost:8501 : vous voyez le titre, deux colonnes de curseurs et de champs numériques réglés sur des valeurs typiques, puis un bouton Estimer. Un clic affiche un grand chiffre, la valeur médiane estimée en dollars, et un encadré qui rappelle qu’il s’agit d’une démonstration. Avec les valeurs par défaut, attendez-vous à une estimation de l’ordre de 200 000 dollars ; en montant le revenu médian, elle doit augmenter nettement. L’application Shiny s’ouvre sur une page avec les réglages à gauche et l’estimation à droite, mise à jour dès qu’un curseur bouge, sans bouton. Si la page affiche une erreur au lieu du chiffre, vérifiez que le fichier du modèle existe au chemin indiqué et que les noms des colonnes sont ceux de l’entraînement.',
        'report_sentence' => null,
        'common_errors' => [
            'Charger le modèle sans cache dans Streamlit : il est relu à chaque mouvement de curseur et l’application devient lente.',
            'Proposer des curseurs dont les bornes dépassent largement les données d’entraînement : le modèle extrapole et affiche des valeurs sans fondement.',
            'Oublier de préciser l’unité de la cible : ici elle est en centaines de milliers de dollars, d’où la multiplication par 100 000.',
            'Mélanger entiers et décimaux dans les arguments d’un même st.number_input (1, 20.0, 5.4) : Streamlit refuse le widget. Écrivez 1.0.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-mlops', 'objectif-industrialiser', 'etape-deployer', 'outil-streamlit', 'outil-scikit-learn', 'outil-shiny', 'outil-ranger'],
        'variants' => [
            [
                'slug' => 'python-streamlit',
                'language' => 'python',
                'libraries' => ['streamlit', 'pandas', 'joblib', 'scikit-learn'],
                'target_versions' => ['Python 3.12', 'Streamlit 1.40', 'pandas 2.2', 'scikit-learn 1.5'],
                'executed' => false,
                'code' => <<<'PY'
"""Application de démonstration (fichier app.py), lancée avec : streamlit run app.py"""
import joblib
import pandas as pd
import streamlit as st


@st.cache_resource
def charger_modele():
    return joblib.load("models/modele_rf.joblib")


st.set_page_config(page_title="Prix des logements")
st.title("Estimer la valeur d'un quartier californien")
st.caption("Démonstration : forêt aléatoire entraînée sur logements_californie.csv")

modele = charger_modele()
col1, col2 = st.columns(2)
with col1:
    revenu = st.slider("Revenu médian (dizaines de milliers de $)", 0.5, 15.0, 3.9, 0.1)
    age = st.slider("Âge médian des logements (années)", 1, 52, 29)
    pieces = st.number_input("Pièces moyennes par logement", 1.0, 20.0, 5.4)
    chambres = st.number_input("Chambres moyennes par logement", 0.5, 10.0, 1.1)
with col2:
    population = st.number_input("Population du quartier", 3, 40000, 1400)
    occupants = st.number_input("Occupants moyens par logement", 0.5, 20.0, 3.0)
    latitude = st.slider("Latitude", 32.5, 42.0, 34.2)
    longitude = st.slider("Longitude", -124.4, -114.3, -118.5)

ligne = pd.DataFrame([{
    "revenu_median": revenu, "age_median_logement": age, "pieces_moyennes": pieces,
    "chambres_moyennes": chambres, "population": population, "occupants_moyens": occupants,
    "latitude": latitude, "longitude": longitude,
}])
if st.button("Estimer"):
    valeur = modele.predict(ligne)[0]
    st.metric("Valeur médiane estimée", f"{valeur * 100_000:,.0f} $".replace(",", " "))
    st.info("Estimation d'un modèle de démonstration : ne l'utilisez pas pour une décision réelle.")
PY,
                'explanations' => [
                    ['title' => 'Charger le modèle une seule fois', 'explanation' => 'Streamlit relit tout le script à chaque action de l’utilisateur. Le décorateur st.cache_resource garde en mémoire le résultat de charger_modele : le fichier n’est lu qu’au premier passage.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'En-tête de la page', 'explanation' => 'set_page_config fixe le titre de l’onglet du navigateur (il doit être le premier appel d’affichage), title affiche le grand titre et caption une ligne de texte discrète qui dit d’où vient le modèle.', 'line_start' => 12, 'line_end' => 14],
                    ['title' => 'Les réglages', 'explanation' => 'st.columns(2) partage la page en deux colonnes, remplies avec with. st.slider(libellé, min, max, valeur par défaut, pas) affiche un curseur et renvoie la valeur choisie ; st.number_input fait de même avec un champ numérique. Les bornes reprennent le domaine des données d’entraînement et les valeurs par défaut sont des valeurs typiques.', 'line_start' => 16, 'line_end' => 27],
                    ['title' => 'La ligne à prédire', 'explanation' => 'Les huit valeurs sont rangées dans un DataFrame d’une ligne, avec exactement les noms de colonnes utilisés à l’entraînement, dans le même ordre.', 'line_start' => 29, 'line_end' => 33],
                    ['title' => 'Prédire et afficher', 'explanation' => 'st.button renvoie True au moment du clic. La prédiction, en centaines de milliers de dollars, est convertie en dollars, mise en forme avec un séparateur de milliers (l’espace, à la française) et affichée en grand par st.metric. st.info ajoute un encadré qui rappelle les limites de la démonstration.', 'line_start' => 34, 'line_end' => 37],
                ],
                'parameters' => [
                    ['name' => 'st.slider (min, max, valeur, pas)', 'role' => 'Bornes, valeur initiale et pas du curseur.', 'effect_if_increased' => 'Des bornes plus larges permettent d’explorer plus loin, au risque de sortir du domaine connu du modèle.', 'starting_value' => 'Le domaine observé dans les données'],
                    ['name' => '@st.cache_resource', 'role' => 'Garde en mémoire un objet lourd (modèle, connexion) entre deux exécutions du script.', 'effect_if_increased' => 'Sans lui, le modèle est rechargé à chaque interaction.', 'starting_value' => 'Toujours pour le chargement du modèle'],
                    ['name' => 'st.button', 'role' => 'Déclenche la prédiction seulement au clic.', 'effect_if_increased' => 'Sans bouton, la prédiction se met à jour à chaque réglage, comme dans Shiny.', 'starting_value' => 'Un bouton Estimer'],
                ],
            ],
            [
                'slug' => 'r-shiny',
                'language' => 'r',
                'libraries' => ['shiny', 'ranger'],
                'target_versions' => ['R 4.4', 'shiny 1.9', 'ranger 0.17'],
                'executed' => false,
                'code' => <<<'RCODE'
# Fichier app.R, lancé avec : shiny::runApp()
library(shiny)
library(ranger)

modele <- readRDS("models/modele_ranger.rds")   # chargé une fois, au démarrage

ui <- fluidPage(
  titlePanel("Estimer la valeur d'un quartier californien"),
  sidebarLayout(
    sidebarPanel(
      sliderInput("revenu_median", "Revenu médian (dizaines de milliers de $)", 0.5, 15, 3.9, step = 0.1),
      sliderInput("age_median_logement", "Âge médian des logements", 1, 52, 29),
      numericInput("pieces_moyennes", "Pièces moyennes", 5.4, min = 1, max = 20),
      numericInput("chambres_moyennes", "Chambres moyennes", 1.1, min = 0.5, max = 10),
      numericInput("population", "Population du quartier", 1400, min = 3),
      numericInput("occupants_moyens", "Occupants moyens", 3, min = 0.5),
      sliderInput("latitude", "Latitude", 32.5, 42, 34.2),
      sliderInput("longitude", "Longitude", -124.4, -114.3, -118.5)
    ),
    mainPanel(
      h3(textOutput("estimation")),
      p("Modèle de démonstration : ne l'utilisez pas pour une décision réelle.")
    )
  )
)

server <- function(input, output, session) {
  output$estimation <- renderText({
    variables <- c("revenu_median", "age_median_logement", "pieces_moyennes", "chambres_moyennes",
                   "population", "occupants_moyens", "latitude", "longitude")
    ligne <- as.data.frame(lapply(setNames(variables, variables), function(v) input[[v]]))
    req(!anyNA(ligne))
    valeur <- predict(modele, data = ligne)$predictions
    paste("Valeur médiane estimée :", format(round(valeur * 1e5), big.mark = " "), "$")
  })
}

shinyApp(ui, server)
RCODE,
                'explanations' => [
                    ['title' => 'Packages et modèle', 'explanation' => 'Le code placé hors de ui et server est exécuté une seule fois, au lancement de l’application : c’est le bon endroit pour charger le modèle ranger sauvegardé avec saveRDS.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'L’interface : les réglages', 'explanation' => 'fluidPage crée une page qui s’adapte à la largeur de l’écran ; sidebarLayout la partage en un panneau latéral et une zone principale. Chaque sliderInput ou numericInput a un identifiant (le premier argument), choisi égal au nom de la colonne du modèle, un libellé, puis bornes et valeur initiale.', 'line_start' => 7, 'line_end' => 18],
                    ['title' => 'L’interface : la sortie', 'explanation' => 'textOutput("estimation") réserve la place d’un texte calculé par le serveur, affiché en titre de niveau 3 avec h3 ; p ajoute un paragraphe d’avertissement.', 'line_start' => 19, 'line_end' => 25],
                    ['title' => 'Le serveur réactif', 'explanation' => 'renderText calcule le texte et le recalcule automatiquement dès qu’une valeur input$… qu’il lit change. lapply va chercher les huit entrées par leur nom et as.data.frame en fait une ligne, avec les noms de colonnes de l’entraînement. req arrête le calcul sans erreur si un champ numérique a été vidé. La prédiction est convertie en dollars et formatée avec un espace comme séparateur de milliers.', 'line_start' => 27, 'line_end' => 36],
                    ['title' => 'Assembler l’application', 'explanation' => 'shinyApp relie l’interface et le serveur. Lancée avec runApp() depuis le dossier du projet, l’application s’ouvre dans le navigateur.', 'line_start' => 38, 'line_end' => 38],
                ],
                'parameters' => [
                    ['name' => 'inputId (premier argument)', 'role' => 'Nom sous lequel la valeur est lue dans input$….', 'effect_if_increased' => 'Le choisir égal au nom de la colonne du modèle simplifie la construction de la ligne à prédire.', 'starting_value' => 'Le nom exact de la variable'],
                    ['name' => 'step', 'role' => 'Pas du curseur.', 'effect_if_increased' => 'Un pas plus grand rend le réglage plus grossier mais plus rapide.', 'starting_value' => '0.1 pour le revenu'],
                    ['name' => 'req()', 'role' => 'Interrompt silencieusement un calcul réactif si une condition n’est pas remplie.', 'effect_if_increased' => 'Sans req, un champ vide provoque un message d’erreur rouge dans la page.', 'starting_value' => 'req(!anyNA(ligne))'],
                ],
            ],
        ],
    ],
];

$liens = [
    ['notebook-vers-projet', 'exporter-donnees-modeles', 'precedente'],
    ['notebook-vers-projet', 'environnements-reproductibles', 'suivante'],
    ['notebook-vers-projet', 'scripts-propres-fonctions', 'alternative'],
    ['environnements-reproductibles', 'notebook-vers-projet', 'precedente'],
    ['environnements-reproductibles', 'suivi-experiences-mlflow', 'suivante'],
    ['environnements-reproductibles', 'environnement-travail-python-r', 'alternative'],
    ['suivi-experiences-mlflow', 'environnements-reproductibles', 'precedente'],
    ['suivi-experiences-mlflow', 'versionner-donnees-dvc', 'suivante'],
    ['suivi-experiences-mlflow', 'recherche-hyperparametres', 'alternative'],
    ['versionner-donnees-dvc', 'suivi-experiences-mlflow', 'precedente'],
    ['versionner-donnees-dvc', 'servir-modele-api', 'suivante'],
    ['versionner-donnees-dvc', 'git-github-donnees', 'alternative'],
    ['servir-modele-api', 'versionner-donnees-dvc', 'precedente'],
    ['servir-modele-api', 'docker-modele', 'suivante'],
    ['servir-modele-api', 'application-demo-modele', 'alternative'],
    ['docker-modele', 'servir-modele-api', 'precedente'],
    ['docker-modele', 'tests-data-science', 'suivante'],
    ['docker-modele', 'environnements-reproductibles', 'alternative'],
    ['tests-data-science', 'docker-modele', 'precedente'],
    ['tests-data-science', 'ci-cd-github-actions', 'suivante'],
    ['tests-data-science', 'fuite-donnees', 'alternative'],
    ['ci-cd-github-actions', 'tests-data-science', 'precedente'],
    ['ci-cd-github-actions', 'surveiller-modele-production', 'suivante'],
    ['surveiller-modele-production', 'ci-cd-github-actions', 'precedente'],
    ['surveiller-modele-production', 'pipeline-ml-bout-en-bout', 'suivante'],
    ['surveiller-modele-production', 'metriques-regression', 'alternative'],
    ['pipeline-ml-bout-en-bout', 'surveiller-modele-production', 'precedente'],
    ['pipeline-ml-bout-en-bout', 'application-demo-modele', 'suivante'],
    ['pipeline-ml-bout-en-bout', 'pipelines-preparation', 'alternative'],
    ['application-demo-modele', 'pipeline-ml-bout-en-bout', 'precedente'],
    ['application-demo-modele', 'rediger-resultats', 'suivante'],
    ['application-demo-modele', 'tableau-de-bord-interactif', 'alternative'],
];

return [
    'taxonomies' => [
        ['type' => 'outil', 'name' => 'DVC', 'slug' => 'outil-dvc'],
        ['type' => 'outil', 'name' => 'GitHub Actions', 'slug' => 'outil-github-actions'],
        ['type' => 'outil', 'name' => 'pytest', 'slug' => 'outil-pytest'],
        ['type' => 'outil', 'name' => 'Pandera', 'slug' => 'outil-pandera'],
        ['type' => 'outil', 'name' => 'testthat (R)', 'slug' => 'outil-testthat'],
        ['type' => 'outil', 'name' => 'plumber (R)', 'slug' => 'outil-plumber'],
        ['type' => 'outil', 'name' => 'Prefect', 'slug' => 'outil-prefect'],
        ['type' => 'outil', 'name' => 'targets (R)', 'slug' => 'outil-targets'],
        ['type' => 'outil', 'name' => 'renv (R)', 'slug' => 'outil-renv'],
        ['type' => 'outil', 'name' => 'ranger (R)', 'slug' => 'outil-ranger'],
    ],
    'fiches' => $fiches,
    'links' => $liens,
];
