<?php

// Lot 82 : IA générative et LLM (fonctionnement, exécution locale, prompts, embeddings,
// bases vectorielles, RAG, évaluation, fine-tuning, agents, images, données synthétiques), onze fiches.
// Code non exécuté : la machine de vérification n'a ni PyTorch, ni Ollama, ni modèle de langage.
// Principe commun : uniquement des modèles open source exécutés en local, sans clé d'API,
// pour que les données de l'entreprise ne quittent pas la machine.

$partie = 'Partie 13 : IA générative et LLM';

$fiches = [
    // 1. Fonctionnement d'un LLM.
    [
        'slug' => 'fonctionnement-llm',
        'title' => 'Comment fonctionne un LLM : tokens, entraînement, limites',
        'level' => 'debutant',
        'summary' => 'Comprendre ce que fait un grand modèle de langage : découper le texte en tokens, prédire le token suivant, et pourquoi il peut se tromper avec assurance.',
        'principle' => 'Un LLM (Large Language Model, grand modèle de langage) est un réseau de neurones de type transformer qui fait une seule chose : à partir d’un début de texte, il donne une probabilité pour chaque token (morceau de mot) qui pourrait venir ensuite. Le texte est d’abord découpé en tokens par un tokenizer (découpeur), puis chaque token devient un nombre. Le modèle apprend en trois temps : le pré-entraînement (pretraining) sur des milliards de phrases, où il apprend à prédire le token suivant ; le fine-tuning (ajustement fin) sur des exemples de questions et de réponses, qui en fait un assistant ; l’alignement (par exemple avec des préférences humaines), qui l’oriente vers des réponses utiles et prudentes. Pour générer, le modèle choisit un token, l’ajoute au texte et recommence, jusqu’à une longueur maximale. Il ne consulte aucune base de faits : il produit la suite la plus plausible, ce qui explique les hallucinations, c’est-à-dire des affirmations fausses énoncées avec assurance. Ses connaissances s’arrêtent à la date de ses données d’entraînement et il ne voit qu’un nombre limité de tokens à la fois (la fenêtre de contexte).',
        'when_to_use' => [
            'Vous débutez avec les LLM et voulez comprendre ce qu’il y a derrière une réponse, avant de les utiliser dans un projet.',
            'Vous devez expliquer à une équipe pourquoi un assistant peut inventer une référence ou un chiffre.',
            'Vous voulez estimer la longueur d’un texte en tokens, l’unité qui détermine la fenêtre de contexte et la vitesse de génération.',
        ],
        'when_to_avoid' => [
            'Vous cherchez à obtenir de bonnes réponses d’un assistant : passez directement aux fiches sur l’exécution locale et le prompt engineering.',
            'Vous avez besoin d’un résultat exact et vérifiable (calcul, règle de gestion) : un programme classique ou une requête SQL est plus fiable qu’un LLM.',
            'Votre machine a moins de 4 Go de mémoire libre : même un petit modèle risque d’être très lent ou de ne pas se charger.',
        ],
        'result_reading' => 'Le programme affiche d’abord le nombre de tokens de la phrase, puis une ligne par token : son identifiant (un entier) et le morceau de texte correspondant. Vous devez voir que les mots courts et fréquents forment un seul token, souvent précédé d’une espace (« ’ données’ »), alors que les mots rares ou accentués sont coupés en plusieurs morceaux ; un caractère accentué isolé peut même s’afficher comme un symbole étrange, car il est codé sur plusieurs octets. Le deuxième bloc affiche les 5 tokens les plus probables après « La capitale de la France est », avec leur probabilité entre 0 et 1 : « Paris » (avec une espace devant) doit arriver en tête avec une probabilité nettement plus forte que les suivants. La génération sans échantillonnage donne toujours la même suite ; la génération avec une température de 1.2 donne une suite différente si vous changez la graine, parfois moins cohérente. Si la première proposition n’a aucun rapport avec la phrase, vérifiez le nom du modèle chargé.',
        'report_sentence' => null,
        'common_errors' => [
            'Croire qu’un LLM « sait » ou « vérifie » : il prédit une suite plausible. Toute information factuelle importante doit être contrôlée dans une source.',
            'Compter en mots au lieu de tokens : en français, un mot vaut en moyenne plus d’un token, et la limite de contexte s’exprime en tokens.',
            'Confondre modèle de base et modèle instruct : un modèle de base complète du texte, seul un modèle ajusté (instruct, chat) suit des consignes.',
            'Penser qu’une température à 0 rend la réponse juste : elle la rend seulement reproductible, pas plus exacte.',
            'Ignorer la date de fin des données d’entraînement : le modèle ne connaît pas les événements récents ni vos documents internes.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-ia-generative', 'objectif-traiter-texte', 'etape-explorer', 'outil-hugging-face', 'outil-pytorch'],
        'variants' => [
            [
                'slug' => 'python-transformers',
                'language' => 'python',
                'libraries' => ['transformers', 'torch'],
                'target_versions' => ['Python 3.12', 'transformers 4.46', 'PyTorch 2.5'],
                'executed' => false,
                'code' => <<<'PY'
import torch
from transformers import AutoModelForCausalLM, AutoTokenizer

# Petit modèle open source (0,5 milliard de paramètres, environ 1 Go), téléchargé une
# seule fois depuis le Hub Hugging Face puis exécuté entièrement sur votre machine.
nom_modele = "Qwen/Qwen2.5-0.5B"
tokenizer = AutoTokenizer.from_pretrained(nom_modele)
modele = AutoModelForCausalLM.from_pretrained(nom_modele)
modele.eval()

# 1. Tokenisation : la phrase devient une suite de nombres (identifiants de tokens).
phrase = "Les données de l'entreprise restent sur la machine."
identifiants = tokenizer(phrase)["input_ids"]
print("Nombre de tokens :", len(identifiants))
for ident in identifiants:
    print(ident, repr(tokenizer.decode([ident])))

# 2. Probabilités du token suivant après un début de phrase.
debut = "La capitale de la France est"
entree = tokenizer(debut, return_tensors="pt")
with torch.no_grad():
    sortie = modele(**entree)
scores = sortie.logits[0, -1]               # scores bruts (logits) pour le dernier token
probas = torch.softmax(scores, dim=-1)      # conversion en probabilités qui somment à 1
meilleurs = torch.topk(probas, k=5)
for p, ident in zip(meilleurs.values.tolist(), meilleurs.indices.tolist()):
    print(f"{tokenizer.decode([ident])!r:>12}  {p:.3f}")

# 3. Génération : choisir un token, l'ajouter au texte, recommencer.
genere = modele.generate(**entree, max_new_tokens=20, do_sample=False)
print(tokenizer.decode(genere[0], skip_special_tokens=True))

# 4. Avec échantillonnage, la température rend la suite plus ou moins variée.
torch.manual_seed(42)
varie = modele.generate(**entree, max_new_tokens=20, do_sample=True, temperature=1.2)
print(tokenizer.decode(varie[0], skip_special_tokens=True))
PY,
                'explanations' => [
                    ['title' => 'Charger le tokenizer et le modèle', 'explanation' => 'AutoTokenizer et AutoModelForCausalLM vont chercher sur le Hub Hugging Face les fichiers du modèle nommé, puis les gardent en cache sur le disque : les exécutions suivantes se font sans réseau. Qwen2.5-0.5B est un modèle de base à poids ouverts (licence Apache 2.0) assez petit pour tourner sur un processeur. eval() passe le modèle en mode prédiction (pas d’entraînement).', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Découper une phrase en tokens', 'explanation' => 'Appeler le tokenizer sur une phrase renvoie un dictionnaire dont la clé input_ids contient la liste des identifiants. La boucle décode chaque identifiant séparément pour montrer le morceau de texte qu’il représente ; repr affiche les guillemets, ce qui rend visibles les espaces au début des tokens.', 'line_start' => 11, 'line_end' => 16],
                    ['title' => 'Calculer les scores du token suivant', 'explanation' => 'return_tensors="pt" produit des tenseurs PyTorch, le format attendu par le modèle. torch.no_grad() désactive le calcul des gradients, inutile pour prédire. logits contient un score par token du vocabulaire (environ 150 000) et par position ; [0, -1] prend la dernière position de la première phrase, celle qui prédit la suite. softmax transforme ces scores en probabilités.', 'line_start' => 18, 'line_end' => 24],
                    ['title' => 'Afficher les 5 tokens les plus probables', 'explanation' => 'topk renvoie les 5 plus grandes probabilités et leurs positions dans le vocabulaire, c’est-à-dire les identifiants des tokens. On décode chaque identifiant et on l’affiche avec sa probabilité arrondie à 3 décimales.', 'line_start' => 25, 'line_end' => 27],
                    ['title' => 'Générer une suite déterministe', 'explanation' => 'generate répète la prédiction : à chaque pas, le token choisi est ajouté au texte. Avec do_sample=False, c’est toujours le plus probable qui est retenu (décodage glouton), donc le résultat est identique à chaque exécution. skip_special_tokens retire les marqueurs techniques du texte affiché.', 'line_start' => 29, 'line_end' => 31],
                    ['title' => 'Générer avec échantillonnage', 'explanation' => 'Avec do_sample=True, le token est tiré au hasard selon les probabilités. La température les modifie avant le tirage : au-dessus de 1, les tokens peu probables gagnent du poids et le texte devient plus varié mais moins fiable. torch.manual_seed fixe le hasard pour pouvoir reproduire l’exemple.', 'line_start' => 33, 'line_end' => 36],
                ],
                'parameters' => [
                    ['name' => 'max_new_tokens', 'role' => 'Nombre maximal de tokens ajoutés par la génération.', 'effect_if_increased' => 'Texte plus long, temps de calcul proportionnel ; le modèle peut aussi s’arrêter avant s’il produit un token de fin.', 'starting_value' => '20 pour un essai, 200 à 500 pour une vraie réponse'],
                    ['name' => 'do_sample', 'role' => 'Choisit entre le token le plus probable (False) et un tirage au hasard (True).', 'effect_if_increased' => 'True donne des réponses variées d’une exécution à l’autre ; False donne une réponse reproductible, parfois répétitive.', 'starting_value' => 'False pour comprendre, True pour un usage créatif'],
                    ['name' => 'temperature', 'role' => 'Aplatit (au-dessus de 1) ou accentue (en dessous de 1) les écarts de probabilité avant le tirage.', 'effect_if_increased' => 'Plus elle est haute, plus le texte est surprenant et risque d’être incohérent.', 'starting_value' => '0.7 pour un assistant, 0 à 0.2 pour une extraction'],
                    ['name' => 'k (topk)', 'role' => 'Nombre de tokens candidats affichés.', 'effect_if_increased' => 'Montre davantage de suites possibles, de plus en plus improbables.', 'starting_value' => '5'],
                ],
            ],
        ],
    ],

    // 2. Faire tourner un LLM en local.
    [
        'slug' => 'llm-local-ollama',
        'title' => 'Faire tourner un LLM en local : Ollama, llama.cpp, quantification',
        'level' => 'intermediaire',
        'summary' => 'Installer un modèle de langage open source sur votre propre machine avec Ollama, choisir sa taille et sa quantification selon le matériel, et l’interroger en ligne de commande ou en Python.',
        'principle' => 'Un LLM open source (à poids ouverts : Llama, Qwen, Mistral, Gemma…) peut être téléchargé et exécuté sur votre ordinateur ou un serveur de l’entreprise : aucune donnée n’est envoyée à un service extérieur. La difficulté est la mémoire : un modèle de 7 milliards de paramètres stockés sur 16 bits occupe environ 14 Go. La quantification réduit chaque paramètre à 8, 5 ou 4 bits ; en 4 bits, le même modèle tient dans 4 à 5 Go, avec une perte de qualité souvent faible. Le format de fichier GGUF, créé par le projet llama.cpp, stocke ces modèles quantifiés (le suffixe q4_K_M désigne une quantification sur environ 4 bits). Ollama s’appuie sur llama.cpp et simplifie tout : il télécharge les modèles, les charge sur la carte graphique s’il y en a une (sinon sur le processeur), et ouvre une API locale sur le port 11434. Comptez environ la taille du fichier en mémoire vive ou en mémoire graphique, plus 1 à 2 Go pour le contexte ; sur processeur seul, un modèle de 3 milliards de paramètres répond à une vitesse de lecture confortable, un modèle de 7 à 8 milliards demande de la patience.',
        'when_to_use' => [
            'Vos textes sont confidentiels (contrats, dossiers clients, données de santé) et ne doivent pas sortir de l’entreprise.',
            'Vous voulez prototyper sans clé d’API ni coût à l’usage, et garder la maîtrise de la version exacte du modèle.',
            'Vous devez traiter un grand volume de textes en lot, où un modèle local évite les limites de débit d’un service en ligne.',
        ],
        'when_to_avoid' => [
            'Vous avez besoin du niveau des plus grands modèles (raisonnement long, code complexe) et vos données ne sont pas sensibles : un modèle local de taille modeste sera moins bon.',
            'Votre machine a moins de 8 Go de mémoire vive : limitez-vous aux modèles de 1 à 3 milliards de paramètres, ou utilisez un serveur.',
            'Vous devez servir des dizaines d’utilisateurs en même temps : Ollama convient à un poste ou une petite équipe, un serveur dédié (vLLM, llama.cpp en mode serveur) tient mieux la charge.',
        ],
        'result_reading' => 'En ligne de commande, ollama pull affiche une barre de progression puis « success ». ollama list montre un tableau : nom du modèle, identifiant, taille (de l’ordre de 2 Go pour llama3.2:3b et 4,7 Go pour qwen2.5 7b en 4 bits) et date de modification. ollama run affiche la réponse en texte libre. ollama show liste l’architecture, le nombre de paramètres, la longueur de contexte et la quantification (Q4_K_M). ollama ps indique, pour chaque modèle chargé, la mémoire occupée et la colonne PROCESSOR : « 100% GPU » signifie que tout tient sur la carte graphique ; un partage du type « 40%/60% CPU/GPU » signale un modèle trop gros, donc lent. L’appel curl renvoie un objet JSON dont le champ response contient le texte. En Python, vous lisez la réponse, puis une ligne de vitesse : sur processeur, quelques tokens par seconde à une vingtaine ; sur une carte graphique récente, plusieurs dizaines. Si vous obtenez une erreur de connexion, le service Ollama n’est pas démarré ; si le modèle est introuvable, faites d’abord ollama pull.',
        'report_sentence' => null,
        'common_errors' => [
            'Télécharger un modèle trop gros pour la mémoire disponible : il se charge en partie sur le processeur et devient très lent. Vérifiez avec ollama ps.',
            'Oublier que la fenêtre de contexte consomme aussi de la mémoire : augmenter num_ctx à 32 000 tokens peut faire déborder un modèle qui tenait.',
            'Comparer des modèles avec des quantifications différentes sans le savoir : notez toujours le tag complet (qwen2.5:7b-instruct-q4_K_M) dans vos résultats.',
            'Exposer le port 11434 sur le réseau sans protection : l’API d’Ollama n’a pas d’authentification, elle doit rester sur localhost ou derrière un proxy.',
            'Vérifier la licence trop tard : « open source » couvre des licences différentes (Apache 2.0, licences communautaires avec conditions d’usage).',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-ia-generative', 'objectif-industrialiser', 'etape-deployer', 'outil-ollama', 'outil-llama-cpp'],
        'variants' => [
            [
                'slug' => 'bash-ollama',
                'language' => 'bash',
                'libraries' => ['Ollama', 'llama.cpp'],
                'target_versions' => ['Ollama 0.5', 'llama.cpp (version 2025)'],
                'executed' => false,
                'code' => <<<'BASH'
# Installation sous Linux avec le script officiel ; sous Windows et macOS,
# téléchargez l'installeur sur ollama.com. Ollama tourne ensuite en tâche de fond.
curl -fsSL https://ollama.com/install.sh | sh
ollama --version

# Télécharger des modèles open source déjà quantifiés (format GGUF, environ 4 bits).
ollama pull llama3.2:3b                    # environ 2 Go, tourne sur un portable récent
ollama pull qwen2.5:7b-instruct-q4_K_M     # environ 4,7 Go, meilleur en français
ollama list                                # modèles présents et taille sur le disque

# Poser une question directement dans le terminal.
ollama run llama3.2:3b "Explique en deux phrases ce qu'est une médiane."

# Caractéristiques du modèle : paramètres, quantification, longueur de contexte.
ollama show qwen2.5:7b-instruct-q4_K_M

# Modèles chargés en mémoire et répartition processeur / carte graphique.
ollama ps

# L'API locale écoute sur le port 11434 : aucune donnée ne sort de la machine.
curl http://localhost:11434/api/generate -d '{
  "model": "llama3.2:3b",
  "prompt": "Donne trois idées de graphiques pour des ventes mensuelles.",
  "stream": false,
  "options": {"temperature": 0.2, "num_ctx": 4096}
}'

# Alternative sans service : llama.cpp lit directement un fichier GGUF (autre terminal).
llama-server -m qwen2.5-7b-instruct-q4_k_m.gguf --port 8080 -c 4096

# Décharger un modèle de la mémoire (il reste sur le disque).
ollama stop qwen2.5:7b-instruct-q4_K_M
BASH,
                'explanations' => [
                    ['title' => 'Installer Ollama', 'explanation' => 'Sous Linux, le script officiel installe Ollama et le déclare comme service qui démarre avec la machine. Sous Windows et macOS, l’installeur graphique fait de même. ollama --version confirme que la commande est disponible. L’installation n’a besoin du réseau qu’une fois.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Télécharger et lister les modèles', 'explanation' => 'ollama pull télécharge un modèle depuis la bibliothèque d’Ollama. Le nom avant les deux-points est la famille, la partie après est le tag : taille (3b, 7b pour 3 ou 7 milliards de paramètres), variante (instruct, ajustée pour suivre des consignes) et quantification (q4_K_M). ollama list montre ce qui est déjà sur le disque.', 'line_start' => 6, 'line_end' => 9],
                    ['title' => 'Interroger le modèle et l’inspecter', 'explanation' => 'ollama run avec un texte entre guillemets pose une seule question et rend la main ; sans texte, il ouvre une conversation interactive (quittez avec /bye). ollama show affiche la fiche technique du modèle. ollama ps indique quels modèles sont en mémoire et s’ils tournent sur la carte graphique (GPU) ou le processeur (CPU).', 'line_start' => 11, 'line_end' => 18],
                    ['title' => 'Appeler l’API locale', 'explanation' => 'Ollama expose une API HTTP sur localhost:11434. La route /api/generate reçoit un objet JSON : le modèle, le texte (prompt), stream à false pour recevoir la réponse en une fois, et des options de génération. Tout programme (Python, R, un outil interne) peut ainsi utiliser le modèle sans que les données quittent la machine.', 'line_start' => 20, 'line_end' => 26],
                    ['title' => 'llama.cpp et libération de la mémoire', 'explanation' => 'llama-server, fourni par llama.cpp, charge directement un fichier GGUF téléchargé à la main (par exemple depuis le Hub Hugging Face) et ouvre une API compatible sur le port 8080 ; il occupe le terminal, lancez-le dans une fenêtre à part. -c fixe la longueur de contexte. ollama stop retire un modèle de la mémoire sans l’effacer du disque (ollama rm l’efface).', 'line_start' => 28, 'line_end' => 32],
                ],
                'parameters' => [
                    ['name' => 'Tag du modèle (3b, 7b, q4_K_M)', 'role' => 'Choisit la taille du modèle et sa quantification.', 'effect_if_increased' => 'Plus de paramètres ou plus de bits : meilleures réponses, mais plus de mémoire et une génération plus lente.', 'starting_value' => 'llama3.2:3b sur un portable, un 7b ou 8b en q4_K_M avec 8 Go de mémoire graphique'],
                    ['name' => 'num_ctx / -c', 'role' => 'Longueur de contexte : nombre de tokens que le modèle voit en une fois (consigne, documents et réponse).', 'effect_if_increased' => 'Permet de longs documents, mais la mémoire occupée et le temps de traitement augmentent.', 'starting_value' => '4096'],
                    ['name' => 'temperature', 'role' => 'Dosage du hasard dans le choix des tokens.', 'effect_if_increased' => 'Réponses plus variées et moins prévisibles.', 'starting_value' => '0.2 pour des réponses factuelles'],
                    ['name' => 'stream', 'role' => 'Envoie la réponse morceau par morceau (true) ou d’un bloc (false).', 'effect_if_increased' => 'true affiche le texte au fur et à mesure, plus agréable pour un utilisateur ; false est plus simple à traiter dans un script.', 'starting_value' => 'false dans un script'],
                ],
            ],
            [
                'slug' => 'python-ollama',
                'language' => 'python',
                'libraries' => ['ollama'],
                'target_versions' => ['Python 3.12', 'ollama (Python) 0.4', 'Ollama 0.5'],
                'executed' => false,
                'code' => <<<'PY'
import ollama

# Le service Ollama doit tourner et le modèle avoir été téléchargé (ollama pull).
modele = "llama3.2:3b"

# 1. Une question avec un message système qui fixe le rôle et le ton.
reponse = ollama.chat(
    model=modele,
    messages=[
        {"role": "system", "content": "Tu es un assistant qui répond en français, en trois phrases au plus."},
        {"role": "user", "content": "Quelle différence entre la moyenne et la médiane ?"},
    ],
    options={"temperature": 0.2, "num_ctx": 4096},
)
print(reponse.message.content)

# 2. Vitesse de génération, mesurée par Ollama (durées en nanosecondes).
vitesse = reponse.eval_count / (reponse.eval_duration / 1e9)
print(f"{reponse.eval_count} tokens générés, {vitesse:.1f} tokens par seconde")

# 3. Affichage au fil de l'eau (streaming), utile pour les réponses longues.
flux = ollama.chat(
    model=modele,
    messages=[{"role": "user", "content": "Cite trois usages d'un LLM local en entreprise."}],
    stream=True,
)
for morceau in flux:
    print(morceau.message.content, end="", flush=True)
print()

# 4. Modèles installés, taille et niveau de quantification.
for m in ollama.list().models:
    print(m.model, f"{m.size / 1e9:.1f} Go", m.details.quantization_level)
PY,
                'explanations' => [
                    ['title' => 'Importer le client et choisir le modèle', 'explanation' => 'La librairie ollama (pip install ollama) est un client léger : elle envoie les requêtes au service Ollama local, qui fait le calcul. Le nom du modèle doit correspondre exactement à un modèle téléchargé.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Envoyer une conversation', 'explanation' => 'chat reçoit une liste de messages, chacun avec un rôle : system pour les consignes générales, user pour la question. options transmet les réglages de génération. La réponse est un objet dont message.content contient le texte produit.', 'line_start' => 6, 'line_end' => 15],
                    ['title' => 'Mesurer la vitesse', 'explanation' => 'Ollama renvoie aussi des statistiques : eval_count est le nombre de tokens générés, eval_duration le temps passé en nanosecondes. Leur rapport donne des tokens par seconde, le meilleur indicateur pour comparer deux modèles ou deux machines.', 'line_start' => 17, 'line_end' => 19],
                    ['title' => 'Recevoir la réponse en continu', 'explanation' => 'Avec stream=True, chat renvoie un itérateur : chaque morceau contient quelques caractères. end="" évite le retour à la ligne entre les morceaux et flush=True force l’affichage immédiat. Le print() final termine la ligne.', 'line_start' => 21, 'line_end' => 29],
                    ['title' => 'Lister les modèles installés', 'explanation' => 'ollama.list() renvoie les modèles présents sur la machine. Pour chacun, on affiche son nom, sa taille convertie en gigaoctets et son niveau de quantification, utile pour documenter la configuration exacte utilisée.', 'line_start' => 31, 'line_end' => 33],
                ],
                'parameters' => [
                    ['name' => 'model', 'role' => 'Nom et tag du modèle local à utiliser.', 'effect_if_increased' => 'Un modèle plus grand répond mieux mais plus lentement.', 'starting_value' => 'llama3.2:3b'],
                    ['name' => 'messages (role system)', 'role' => 'Consigne permanente qui cadre toutes les réponses : langue, ton, longueur.', 'effect_if_increased' => 'Une consigne plus précise donne des réponses plus régulières ; trop longue, elle consomme du contexte.', 'starting_value' => 'Une ou deux phrases'],
                    ['name' => 'options.temperature', 'role' => 'Dosage du hasard dans la génération.', 'effect_if_increased' => 'Plus de variété, moins de reproductibilité.', 'starting_value' => '0.2'],
                    ['name' => 'options.num_ctx', 'role' => 'Taille de la fenêtre de contexte en tokens.', 'effect_if_increased' => 'Accepte des textes plus longs, consomme plus de mémoire.', 'starting_value' => '4096'],
                ],
            ],
        ],
    ],

    // 3. Prompt engineering.
    [
        'slug' => 'prompt-engineering',
        'title' => 'Prompt engineering : consignes, exemples et sorties JSON',
        'level' => 'debutant',
        'summary' => 'Écrire des consignes claires pour un LLM local, lui montrer un exemple résolu et obtenir une réponse structurée en JSON, directement exploitable dans un programme.',
        'principle' => 'Le prompt (invite) est tout ce que l’on envoie au modèle : une consigne système, d’éventuels exemples et la demande. Le prompt engineering (conception des invites) consiste à rédiger ce texte pour obtenir des réponses fiables et régulières. Trois leviers suffisent dans la plupart des cas. D’abord une consigne précise : la tâche, le public, les valeurs autorisées, le format attendu, ce qu’il faut faire en cas de doute. Ensuite des exemples résolus (few-shot, quelques exemples) : un ou deux couples question et réponse montrent mieux le format qu’une longue explication. Enfin une sortie structurée : au lieu d’un texte libre, on exige un objet JSON qui respecte un schéma ; Ollama sait contraindre la génération pour que le JSON soit toujours valide. Le programme peut alors lire les champs sans analyser du texte, et vérifier chaque valeur.',
        'when_to_use' => [
            'Vous voulez extraire des informations de textes libres (avis clients, comptes rendus, courriels) vers un tableau.',
            'Vous classez des textes dans des catégories fixées à l’avance, sans données étiquetées pour entraîner un modèle classique.',
            'La réponse du modèle doit être lue par un programme (tableau de bord, base de données, autre étape d’un traitement).',
        ],
        'when_to_avoid' => [
            'Vous disposez de milliers d’exemples étiquetés : un classifieur classique ou un modèle ajusté (fine-tuning) sera plus rapide et plus stable.',
            'La réponse dépend de documents que le modèle n’a jamais vus : il faut lui fournir ces documents, ce que fait le RAG.',
            'La règle est simple et exacte (une expression régulière, un seuil) : du code classique est plus sûr et gratuit à exécuter.',
        ],
        'result_reading' => 'Le programme affiche une ligne par avis : le sentiment, la note puis la liste des thèmes, par exemple un sentiment positif avec une note haute et les thèmes prix et service_client pour le premier avis, et un sentiment négatif avec une note basse et des thèmes comme emballage et qualite pour le second. Les valeurs exactes peuvent varier selon le modèle, mais le format, lui, ne change pas : model_validate_json échoue avec une erreur de validation si un champ manque ou si le sentiment n’est pas l’une des trois valeurs autorisées. Sur un vrai jeu d’avis, comparez les résultats à une centaine d’avis étiquetés à la main avant de faire confiance au système. Un thème absent de la liste autorisée signale une consigne à préciser, ou un champ à déclarer comme liste de valeurs fixes (Literal) dans le schéma.',
        'report_sentence' => null,
        'common_errors' => [
            'Écrire une consigne vague (« analyse cet avis ») : précisez la tâche, les valeurs possibles et le format, comme pour un collègue qui découvre le sujet.',
            'Demander du JSON sans contraindre la sortie : le modèle ajoute parfois une phrase avant ou après, et le programme plante. Utilisez le paramètre format.',
            'Donner des exemples tous semblables (tous positifs) : le modèle a tendance à reproduire la réponse des exemples.',
            'Juger un prompt sur trois essais : mesurez-le sur un petit jeu de test étiqueté, et gardez la version du prompt avec les résultats.',
            'Mettre des données personnelles dans les exemples du prompt : utilisez des exemples fictifs, ils sont recopiés à chaque appel et souvent journalisés.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-ia-generative', 'objectif-traiter-texte', 'etape-preparer', 'outil-ollama'],
        'variants' => [
            [
                'slug' => 'python-ollama',
                'language' => 'python',
                'libraries' => ['ollama', 'pydantic'],
                'target_versions' => ['Python 3.12', 'ollama (Python) 0.4', 'pydantic 2.9', 'Ollama 0.5'],
                'executed' => false,
                'code' => <<<'PY'
from typing import Literal

import ollama
from pydantic import BaseModel


# Structure attendue : Ollama contraint la sortie du modèle à respecter ce schéma.
class Avis(BaseModel):
    sentiment: Literal["positif", "negatif", "neutre"]
    note: int                 # de 1 à 5
    themes: list[str]         # sujets abordés : livraison, prix, qualite...


consigne = """Tu analyses des avis clients sur une boutique en ligne.
Pour chaque avis, donne le sentiment, une note de 1 à 5 et les thèmes abordés.
Thèmes possibles : livraison, prix, qualite, service_client, emballage.
Réponds uniquement en JSON, sans phrase autour."""

# Un exemple résolu (few-shot) montre au modèle le format et le niveau de détail attendus.
exemple_avis = "Colis arrivé avec trois jours de retard, mais le produit est parfait."
exemple_reponse = '{"sentiment": "neutre", "note": 3, "themes": ["livraison", "qualite"]}'

avis = [
    "Prix correct et service client très réactif, je recommande.",
    "Boîte écrasée et article cassé. Remboursement toujours pas reçu.",
]
for texte in avis:
    reponse = ollama.chat(
        model="qwen2.5:7b",
        messages=[
            {"role": "system", "content": consigne},
            {"role": "user", "content": exemple_avis},
            {"role": "assistant", "content": exemple_reponse},
            {"role": "user", "content": texte},
        ],
        format=Avis.model_json_schema(),   # sortie structurée : JSON conforme au schéma
        options={"temperature": 0},
    )
    resultat = Avis.model_validate_json(reponse.message.content)
    print(resultat.sentiment, resultat.note, resultat.themes)
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'Literal sert à limiter un champ à quelques valeurs. ollama dialogue avec le modèle local. pydantic décrit la structure attendue et vérifie les données reçues.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Décrire la sortie attendue', 'explanation' => 'La classe Avis déclare trois champs et leur type. Le sentiment ne peut prendre que trois valeurs, la note est un entier, les thèmes une liste de textes. Ce schéma servira deux fois : pour contraindre le modèle et pour valider sa réponse.', 'line_start' => 7, 'line_end' => 11],
                    ['title' => 'Rédiger la consigne', 'explanation' => 'La consigne système dit qui est le modèle, ce qu’il doit produire, quelles valeurs utiliser et sous quelle forme. Les triples guillemets permettent d’écrire sur plusieurs lignes. Une consigne précise réduit fortement la variabilité des réponses.', 'line_start' => 14, 'line_end' => 17],
                    ['title' => 'Préparer un exemple résolu', 'explanation' => 'L’exemple est un avis fictif accompagné de la réponse idéale, écrite exactement au format voulu. Il sera présenté au modèle comme un échange déjà réalisé.', 'line_start' => 19, 'line_end' => 21],
                    ['title' => 'Les textes à analyser', 'explanation' => 'Deux avis fictifs, sans donnée personnelle. Dans un vrai projet, ils viendraient d’un fichier CSV lu avec pandas.', 'line_start' => 23, 'line_end' => 26],
                    ['title' => 'Interroger le modèle avec un format imposé', 'explanation' => 'Les messages enchaînent la consigne, l’exemple (question puis réponse de l’assistant) et le vrai avis. format reçoit le schéma JSON tiré de la classe Avis : Ollama n’autorise alors que des tokens qui respectent ce schéma. temperature à 0 rend la réponse reproductible.', 'line_start' => 27, 'line_end' => 38],
                    ['title' => 'Valider et utiliser la réponse', 'explanation' => 'model_validate_json lit le texte JSON et construit un objet Avis ; si un champ manque ou a un mauvais type, une erreur explicite est levée au lieu de laisser passer une donnée fausse. Les champs se lisent ensuite comme des attributs.', 'line_start' => 39, 'line_end' => 40],
                ],
                'parameters' => [
                    ['name' => 'format', 'role' => 'Schéma JSON que la réponse doit respecter (ou simplement "json" pour du JSON libre).', 'effect_if_increased' => 'Un schéma plus détaillé (valeurs fixes, champs obligatoires) donne des sorties plus faciles à exploiter.', 'starting_value' => 'Avis.model_json_schema()'],
                    ['name' => 'Exemples few-shot', 'role' => 'Couples question et réponse montrés avant la vraie demande.', 'effect_if_increased' => 'Deux ou trois exemples variés améliorent la régularité ; au-delà, le prompt s’allonge et ralentit chaque appel.', 'starting_value' => '1 à 3 exemples couvrant des cas différents'],
                    ['name' => 'temperature', 'role' => 'Dosage du hasard.', 'effect_if_increased' => 'Des réponses moins reproductibles, défavorables pour une extraction.', 'starting_value' => '0 pour une extraction ou une classification'],
                    ['name' => 'Literal[...]', 'role' => 'Liste fermée de valeurs autorisées pour un champ.', 'effect_if_increased' => 'Plus de valeurs donne plus de nuances mais des catégories plus difficiles à distinguer.', 'starting_value' => '3 à 5 catégories bien définies'],
                ],
            ],
        ],
    ],

    // 4. Embeddings et recherche sémantique.
    [
        'slug' => 'embeddings-recherche-semantique',
        'title' => 'Embeddings et recherche sémantique',
        'level' => 'intermediaire',
        'summary' => 'Transformer des phrases en vecteurs avec un modèle multilingue local, mesurer leur proximité par la similarité cosinus et retrouver les textes de même sens qu’une requête.',
        'principle' => 'Un embedding (plongement) est un vecteur de quelques centaines de nombres qui représente le sens d’un texte. Un modèle comme ceux de sentence-transformers a été entraîné pour que deux phrases de même sens aient des vecteurs proches, même si elles n’ont aucun mot en commun (« mot de passe oublié » et « je n’arrive plus à me connecter »). La proximité se mesure avec la similarité cosinus : le cosinus de l’angle entre deux vecteurs, proche de 1 pour des sens voisins, proche de 0 pour des sujets sans rapport. Quand les vecteurs sont normalisés (longueur 1), le cosinus se réduit à un simple produit scalaire, très rapide à calculer. La recherche sémantique consiste alors à vectoriser une fois tous les documents, puis à vectoriser chaque requête et à renvoyer les documents dont le vecteur est le plus proche. C’est la brique de base des moteurs de recherche internes, du RAG et de la détection de doublons.',
        'when_to_use' => [
            'Vous voulez retrouver des documents par leur sens et pas seulement par les mots exacts (FAQ, tickets de support, procédures).',
            'Vous cherchez des doublons ou des textes quasi identiques dans une base (questions reformulées, fiches produits).',
            'Vous voulez transformer des textes en variables numériques pour un clustering ou un classifieur classique.',
        ],
        'when_to_avoid' => [
            'La recherche porte sur des codes, des références ou des noms propres exacts : une recherche par mots-clés (ou un filtre SQL) est plus fiable.',
            'Vos textes sont très spécialisés (jargon médical, juridique) et le modèle généraliste les rapproche mal : testez un modèle du domaine ou ajustez-le.',
            'Vous avez des millions de documents : le calcul de toutes les similarités devient lent, passez à une base vectorielle.',
        ],
        'result_reading' => 'La première ligne affiche la forme de la matrice : 5 lignes (une par document) et 384 colonnes, la dimension des vecteurs de ce modèle. La similarité entre « mot de passe » et « connexion » doit être nettement positive, plus élevée que celle entre deux phrases sans rapport (paiement et livraison, par exemple). La matrice de similarité est un tableau 5 sur 5, symétrique, avec des 1 sur la diagonale (chaque phrase est identique à elle-même). Pour la requête « J’ai oublié mes identifiants », les deux documents sur le mot de passe et la connexion doivent occuper les deux premiers rangs, devant les phrases sur la livraison ou les retours. Ne comparez pas les scores d’un modèle à l’autre : chaque modèle a son échelle, seul le classement compte. Si tous les scores sont très proches les uns des autres, le modèle est sans doute mal adapté à la langue ou au domaine.',
        'report_sentence' => null,
        'common_errors' => [
            'Utiliser un modèle entraîné seulement en anglais sur des textes français : choisissez un modèle multilingue ou français.',
            'Comparer des vecteurs produits par deux modèles différents : ils vivent dans des espaces sans rapport, la similarité n’a aucun sens.',
            'Oublier de normaliser avant de remplacer le cosinus par un produit scalaire : les textes longs ou fréquents seraient favorisés.',
            'Vectoriser des textes plus longs que la limite du modèle (souvent 128 à 512 tokens) : la fin est coupée sans avertissement. Découpez les longs documents.',
            'Fixer un seuil de similarité universel (par exemple 0,8) sans l’étalonner sur vos données.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-ia-generative', 'domaine-nlp', 'objectif-traiter-texte', 'etape-preparer', 'outil-sentence-transformers', 'outil-hugging-face'],
        'variants' => [
            [
                'slug' => 'python-sentence-transformers',
                'language' => 'python',
                'libraries' => ['sentence-transformers', 'numpy'],
                'target_versions' => ['Python 3.12', 'sentence-transformers 3.3', 'NumPy 2.1'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np
from sentence_transformers import SentenceTransformer

# Modèle multilingue open source (environ 470 Mo), exécuté en local sur processeur.
modele = SentenceTransformer("sentence-transformers/paraphrase-multilingual-MiniLM-L12-v2")

documents = [
    "Comment réinitialiser mon mot de passe ?",
    "La livraison prend en général trois à cinq jours ouvrés.",
    "Je n'arrive plus à me connecter à mon compte.",
    "Les retours sont gratuits pendant trente jours.",
    "Quels moyens de paiement acceptez-vous ?",
]

# Chaque texte devient un vecteur de 384 nombres ; la normalisation ramène sa longueur à 1.
vecteurs = modele.encode(documents, normalize_embeddings=True)
print("Forme de la matrice :", vecteurs.shape)

# Similarité cosinus calculée à la main : produit scalaire divisé par le produit des normes.
a, b = vecteurs[0], vecteurs[2]
cosinus = np.dot(a, b) / (np.linalg.norm(a) * np.linalg.norm(b))
print("Mot de passe / connexion :", round(float(cosinus), 3))

# Matrice de similarité entre tous les documents (vecteurs normalisés : simple produit).
similarites = vecteurs @ vecteurs.T
print(np.round(similarites, 2))

# Recherche sémantique : la requête ne partage presque aucun mot avec la bonne réponse.
requete = "J'ai oublié mes identifiants"
v_requete = modele.encode([requete], normalize_embeddings=True)[0]
scores = vecteurs @ v_requete
for rang, i in enumerate(np.argsort(scores)[::-1][:3], start=1):
    print(rang, round(float(scores[i]), 3), documents[i])
PY,
                'explanations' => [
                    ['title' => 'Charger un modèle d’embeddings multilingue', 'explanation' => 'SentenceTransformer télécharge le modèle depuis le Hub Hugging Face lors du premier appel puis le lit en cache : ensuite, tout se passe sans réseau. Ce modèle a été entraîné sur une cinquantaine de langues, dont le français, pour rapprocher les paraphrases.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Les documents de référence', 'explanation' => 'Cinq phrases fictives de FAQ d’une boutique. Dans un vrai projet, ce seraient vos questions fréquentes, vos tickets ou des paragraphes de documents.', 'line_start' => 7, 'line_end' => 13],
                    ['title' => 'Vectoriser les documents', 'explanation' => 'encode renvoie un tableau NumPy avec une ligne par texte. normalize_embeddings=True divise chaque vecteur par sa longueur : tous les vecteurs ont alors une norme de 1, ce qui simplifie le calcul du cosinus.', 'line_start' => 15, 'line_end' => 17],
                    ['title' => 'Calculer un cosinus à la main', 'explanation' => 'La formule de la similarité cosinus est le produit scalaire (np.dot) divisé par le produit des longueurs (np.linalg.norm). Ici les normes valent déjà 1, mais la formule complète montre ce qui est calculé. float convertit la valeur NumPy en nombre Python pour l’arrondi.', 'line_start' => 19, 'line_end' => 22],
                    ['title' => 'Comparer tous les documents entre eux', 'explanation' => 'Le produit matriciel de la matrice par sa transposée (.T) donne d’un coup tous les cosinus deux à deux. np.round arrondit à 2 décimales pour un affichage lisible.', 'line_start' => 24, 'line_end' => 26],
                    ['title' => 'Chercher les documents les plus proches d’une requête', 'explanation' => 'La requête est vectorisée avec le même modèle et la même normalisation ; [0] prend son unique vecteur. Le produit avec la matrice donne un score par document. argsort trie les positions par score croissant, [::-1] inverse l’ordre et [:3] garde les trois meilleurs.', 'line_start' => 28, 'line_end' => 33],
                ],
                'parameters' => [
                    ['name' => 'Nom du modèle', 'role' => 'Choisit le modèle d’embeddings, donc la langue couverte, la dimension et la qualité.', 'effect_if_increased' => 'Un modèle plus grand (par exemple multilingual-e5-large ou bge-m3) donne souvent de meilleurs classements, mais il est plus lent et ses vecteurs sont plus longs.', 'starting_value' => 'paraphrase-multilingual-MiniLM-L12-v2'],
                    ['name' => 'normalize_embeddings', 'role' => 'Ramène chaque vecteur à une longueur de 1.', 'effect_if_increased' => 'À True, le produit scalaire est égal au cosinus ; à False, il faut diviser par les normes.', 'starting_value' => 'True'],
                    ['name' => '[:3] (nombre de résultats)', 'role' => 'Nombre de documents renvoyés pour une requête.', 'effect_if_increased' => 'Plus de résultats augmente les chances de contenir la bonne réponse, avec plus de bruit.', 'starting_value' => '3 à 5'],
                ],
            ],
        ],
    ],

    // 5. Bases vectorielles.
    [
        'slug' => 'bases-vectorielles',
        'title' => 'Bases vectorielles : indexer et chercher des millions de vecteurs',
        'level' => 'avance',
        'summary' => 'Stocker des embeddings dans un index FAISS, faire une recherche exacte puis approchée (IVF) sur un grand volume, et connaître les alternatives Chroma, Qdrant et pgvector.',
        'principle' => 'Comparer une requête à chaque vecteur un par un devient trop lent au-delà de quelques centaines de milliers de documents. Une base vectorielle range les vecteurs dans un index qui accélère la recherche des plus proches voisins. L’index exact (Flat) compare tout, mais avec des calculs très optimisés ; il convient jusqu’à environ un million de vecteurs. Les index approchés acceptent de rater parfois un voisin pour aller beaucoup plus vite. L’index IVF (inverted file, fichier inversé) regroupe d’abord les vecteurs en groupes avec un k-means, puis ne fouille que les groupes les plus proches de la requête ; l’index HNSW construit un graphe de voisinage que l’on parcourt de proche en proche. On mesure la qualité d’un index approché par son rappel : la part des vrais plus proches voisins effectivement retrouvés. FAISS est une librairie (pas un serveur) qui gère ces index en mémoire ; Chroma et Qdrant sont des bases vectorielles complètes, avec stockage des textes et filtres sur des métadonnées ; pgvector ajoute un type vecteur et ces index à PostgreSQL, pratique si vos données y sont déjà.',
        'when_to_use' => [
            'Vous avez plus de quelques dizaines de milliers de textes à interroger par le sens, avec des temps de réponse courts.',
            'Vous construisez un RAG ou un moteur de recherche interne et devez sauvegarder l’index pour ne pas tout revectoriser à chaque démarrage.',
            'Vous cherchez des voisins dans n’importe quel espace de vecteurs : images, produits, profils de clients décrits par des variables.',
        ],
        'when_to_avoid' => [
            'Vous avez quelques milliers de documents : un produit matriciel NumPy suffit et évite une dépendance de plus.',
            'Vous avez besoin de filtres complexes (date, service, droits d’accès) en plus de la similarité : préférez Qdrant, Chroma ou pgvector à FAISS seul.',
            'Les vecteurs changent sans arrêt (ajouts et suppressions massifs) : un index IVF doit alors être réentraîné régulièrement.',
        ],
        'result_reading' => 'Le premier bloc affiche 3 lignes : un score puis un titre de document, du plus proche au moins proche. Pour la requête sur le remboursement d’un repas, la procédure de remboursement des notes de frais doit arriver en tête. Le deuxième bloc entraîne l’index IVF ; FAISS peut afficher un avertissement si le nombre de vecteurs d’entraînement est faible par rapport au nombre de groupes, ce qui n’est pas le cas ici. Le taux de vecteurs retrouvés en premier est une proportion entre 0 et 1 : avec nprobe=16 sur 1 024 groupes, il doit être élevé, mais légèrement inférieur à 1 est normal pour un index approché. S’il est bas, augmentez nprobe. Le nombre de vecteurs indexés doit valoir 200 000. Le fichier index_documents.faiss apparaît dans le dossier ; sa taille est de l’ordre de 300 Mo (200 000 vecteurs de 384 nombres sur 4 octets).',
        'report_sentence' => null,
        'common_errors' => [
            'Passer des vecteurs en float64 à FAISS : il attend du float32, convertissez avec astype("float32").',
            'Utiliser IndexFlatL2 avec des vecteurs pensés pour le cosinus sans les normaliser : les résultats diffèrent du classement attendu.',
            'Entraîner un index IVF sur trop peu de vecteurs (moins d’une trentaine par groupe) : les groupes sont mal formés et le rappel chute.',
            'Oublier de stocker la correspondance entre position dans l’index et document : FAISS ne renvoie que des numéros de ligne.',
            'Régler nprobe à 1 pour aller vite sans mesurer le rappel : la recherche rate alors une partie des bons documents.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-ia-generative', 'objectif-stocker-requeter', 'objectif-industrialiser', 'etape-deployer', 'outil-faiss', 'outil-sentence-transformers'],
        'variants' => [
            [
                'slug' => 'python-faiss',
                'language' => 'python',
                'libraries' => ['faiss', 'numpy', 'sentence-transformers'],
                'target_versions' => ['Python 3.12', 'faiss-cpu 1.9', 'sentence-transformers 3.3', 'NumPy 2.1'],
                'executed' => false,
                'code' => <<<'PY'
import faiss
import numpy as np
from sentence_transformers import SentenceTransformer

modele = SentenceTransformer("sentence-transformers/paraphrase-multilingual-MiniLM-L12-v2")
documents = [
    "Procédure de remboursement des notes de frais",
    "Règles de télétravail et matériel fourni",
    "Calendrier des congés d'été",
    "Sécurité informatique : choisir un mot de passe robuste",
    "Accueil des nouveaux arrivants : premier jour",
]
vecteurs = modele.encode(documents, normalize_embeddings=True).astype("float32")
dim = vecteurs.shape[1]

# 1. Index exact : compare la requête à tous les vecteurs (produit scalaire = cosinus ici).
index = faiss.IndexFlatIP(dim)
index.add(vecteurs)
requete = modele.encode(["Comment me faire rembourser un repas ?"], normalize_embeddings=True)
scores, positions = index.search(requete.astype("float32"), 3)
for s, p in zip(scores[0], positions[0]):
    print(round(float(s), 3), documents[p])

# 2. Passage à l'échelle : 200 000 vecteurs simulés et un index approché IVF.
rng = np.random.default_rng(42)
grand = rng.normal(size=(200_000, dim)).astype("float32")
faiss.normalize_L2(grand)
quantiseur = faiss.IndexFlatIP(dim)
index_ivf = faiss.IndexIVFFlat(quantiseur, dim, 1024, faiss.METRIC_INNER_PRODUCT)
index_ivf.train(grand)            # k-means : 1 024 groupes de vecteurs voisins
index_ivf.add(grand)
index_ivf.nprobe = 16             # nombre de groupes visités à chaque recherche

# 3. Contrôle : chaque vecteur interrogé doit se retrouver lui-même en premier.
_, voisins = index_ivf.search(grand[:1000], 5)
rappel = np.mean(voisins[:, 0] == np.arange(1000))
print("Taux de vecteurs retrouvés en premier :", round(float(rappel), 3))
print("Vecteurs indexés :", index_ivf.ntotal)

# 4. Sauvegarde sur disque, puis rechargement dans un autre programme.
faiss.write_index(index_ivf, "index_documents.faiss")
index_recharge = faiss.read_index("index_documents.faiss")
PY,
                'explanations' => [
                    ['title' => 'Vectoriser une petite collection', 'explanation' => 'Les titres de documents internes fictifs sont vectorisés avec le modèle multilingue de la fiche sur les embeddings. FAISS exige des nombres en float32, d’où astype. dim récupère la dimension des vecteurs (384) pour construire les index.', 'line_start' => 1, 'line_end' => 14],
                    ['title' => 'Recherche exacte avec IndexFlatIP', 'explanation' => 'IndexFlatIP compare la requête à tous les vecteurs par produit scalaire (IP, inner product) ; comme les vecteurs sont normalisés, c’est le cosinus. add range les vecteurs dans l’index. search renvoie deux tableaux : les scores et les positions des 3 plus proches voisins, une ligne par requête. La position permet de retrouver le texte dans la liste documents.', 'line_start' => 16, 'line_end' => 22],
                    ['title' => 'Construire un index approché IVF', 'explanation' => 'Pour simuler un grand volume, 200 000 vecteurs aléatoires sont tirés avec une graine fixe puis normalisés par faiss.normalize_L2 (sur place). IndexIVFFlat a besoin d’un quantiseur, un index exact qui range les centres des groupes. train lance un k-means pour former 1 024 groupes ; add range ensuite chaque vecteur dans son groupe. nprobe fixe le nombre de groupes explorés par recherche.', 'line_start' => 24, 'line_end' => 32],
                    ['title' => 'Mesurer le rappel', 'explanation' => 'On interroge l’index avec 1 000 vecteurs qu’il contient déjà : le plus proche voisin de chacun devrait être lui-même. La comparaison voisins[:, 0] == np.arange(1000) donne un tableau de vrais et de faux dont la moyenne est le taux de réussite. ntotal compte les vecteurs indexés.', 'line_start' => 34, 'line_end' => 38],
                    ['title' => 'Sauvegarder et recharger l’index', 'explanation' => 'write_index écrit l’index entraîné et rempli dans un fichier ; read_index le recharge sans refaire le k-means ni la vectorisation. Conservez à côté la liste des documents dans le même ordre, car l’index ne stocke que des vecteurs.', 'line_start' => 40, 'line_end' => 42],
                ],
                'parameters' => [
                    ['name' => 'nlist (1024)', 'role' => 'Nombre de groupes formés par le k-means de l’index IVF.', 'effect_if_increased' => 'Des groupes plus petits rendent chaque recherche plus rapide, mais il faut plus de vecteurs pour l’entraînement et un nprobe plus grand pour garder le rappel.', 'starting_value' => 'Environ 4 fois la racine carrée du nombre de vecteurs'],
                    ['name' => 'nprobe', 'role' => 'Nombre de groupes fouillés pour chaque requête.', 'effect_if_increased' => 'Meilleur rappel, recherche plus lente ; nprobe = nlist revient à une recherche exacte.', 'starting_value' => '8 à 32'],
                    ['name' => 'k (search)', 'role' => 'Nombre de voisins renvoyés par requête.', 'effect_if_increased' => 'Plus de résultats, temps de recherche légèrement plus long.', 'starting_value' => '3 à 10'],
                    ['name' => 'METRIC_INNER_PRODUCT', 'role' => 'Mesure de proximité utilisée par l’index.', 'effect_if_increased' => 'Avec METRIC_L2 (distance euclidienne), le plus petit score est le meilleur ; avec le produit scalaire, c’est le plus grand.', 'starting_value' => 'Produit scalaire sur vecteurs normalisés'],
                ],
            ],
        ],
    ],

    // 6. RAG.
    [
        'slug' => 'rag-documents',
        'title' => 'RAG : interroger ses propres documents avec un LLM local',
        'level' => 'avance',
        'summary' => 'Construire un système RAG : découper des documents internes, retrouver les passages utiles par recherche sémantique et faire rédiger la réponse par un LLM local qui cite ses sources.',
        'principle' => 'Un LLM ne connaît pas vos documents internes et invente volontiers quand il ne sait pas. Le RAG (Retrieval-Augmented Generation, génération augmentée par récupération) lui fournit, à chaque question, les passages pertinents de vos documents. Il se déroule en trois temps. L’indexation, faite une fois : les documents sont découpés en morceaux (chunks) de quelques centaines de caractères qui se chevauchent un peu, puis chaque morceau est vectorisé. La récupération, à chaque question : la question est vectorisée et l’on retrouve les morceaux les plus proches. La génération : le modèle reçoit la question et ces morceaux, avec la consigne de répondre uniquement à partir d’eux, de citer ses sources et de dire « je ne sais pas » si l’information manque. Avec un modèle d’embeddings et un LLM tous deux locaux, ni les documents ni les questions ne quittent la machine. Un framework comme LangChain ou LlamaIndex fournit ces briques toutes prêtes ; les écrire soi-même une première fois aide à comprendre ce qu’ils font.',
        'when_to_use' => [
            'Vous voulez un assistant qui répond à partir de vos procédures, contrats, documentations techniques ou comptes rendus.',
            'Les documents changent souvent : il suffit de réindexer, sans réentraîner le modèle.',
            'Chaque réponse doit être vérifiable : le RAG permet d’afficher les passages et les fichiers utilisés.',
        ],
        'when_to_avoid' => [
            'La question demande un calcul sur des données tabulaires (total des ventes par mois) : une requête SQL ou pandas est exacte, le RAG ne l’est pas.',
            'Vous voulez changer le style ou le format des réponses plutôt que leurs connaissances : le prompt engineering ou le fine-tuning conviennent mieux.',
            'Les documents sont des scans sans texte, ou des tableaux complexes : il faut d’abord une extraction fiable du texte (OCR, analyse de mise en page).',
        ],
        'result_reading' => 'Dans la version sans framework, le programme affiche la réponse du modèle, qui doit reprendre l’information des documents et citer des numéros d’extraits entre crochets, par exemple [1]. Viennent ensuite 4 lignes : un score de similarité et le nom du fichier d’où vient chaque extrait, du plus proche au moins proche. Si le bon fichier (par exemple teletravail.txt) n’apparaît pas dans cette liste, le problème vient de la récupération, pas du modèle : revoyez le découpage ou le modèle d’embeddings. S’il apparaît mais que la réponse est fausse, le problème vient de la génération : consigne, taille du modèle ou extraits trop longs. Pour une question dont la réponse ne figure dans aucun document, le modèle doit répondre « je ne sais pas ». La version LangChain affiche de la même façon la réponse puis le chemin des fichiers sources (champ source des métadonnées).',
        'report_sentence' => null,
        'common_errors' => [
            'Découper en morceaux trop longs (le passage utile est noyé) ou trop courts (le contexte est perdu) : testez plusieurs tailles sur vos questions réelles.',
            'Ne pas demander au modèle de s’abstenir : sans consigne, il complète avec ses connaissances générales et le RAG perd son intérêt.',
            'Juger le système sur la seule réponse finale sans regarder les extraits récupérés : on ne sait pas alors quelle étape corriger.',
            'Indexer des documents auxquels tous les utilisateurs n’ont pas droit : la récupération doit respecter les droits d’accès, sinon le RAG divulgue des informations.',
            'Oublier de réindexer après la mise à jour d’un document : le système répond avec l’ancienne version.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-ia-generative', 'objectif-traiter-texte', 'objectif-industrialiser', 'etape-deployer', 'outil-ollama', 'outil-sentence-transformers', 'outil-langchain', 'outil-faiss'],
        'variants' => [
            [
                'slug' => 'python-sans-framework',
                'language' => 'python',
                'libraries' => ['sentence-transformers', 'ollama', 'numpy'],
                'target_versions' => ['Python 3.12', 'sentence-transformers 3.3', 'ollama (Python) 0.4', 'Ollama 0.5'],
                'executed' => false,
                'code' => <<<'PY'
from pathlib import Path

import numpy as np
import ollama
from sentence_transformers import SentenceTransformer

encodeur = SentenceTransformer("sentence-transformers/paraphrase-multilingual-MiniLM-L12-v2")


def decouper(texte, taille=800, chevauchement=150):
    return [texte[d:d + taille] for d in range(0, len(texte), taille - chevauchement)]


# 1. Indexation : documents internes en .txt, découpés puis vectorisés une seule fois.
morceaux, sources = [], []
for fichier in sorted(Path("documents").glob("*.txt")):
    for m in decouper(fichier.read_text(encoding="utf-8")):
        morceaux.append(m)
        sources.append(fichier.name)
vecteurs = encodeur.encode(morceaux, normalize_embeddings=True)


def recuperer(question, k=4):
    q = encodeur.encode([question], normalize_embeddings=True)[0]
    scores = vecteurs @ q
    return [(sources[i], morceaux[i], float(scores[i])) for i in np.argsort(scores)[::-1][:k]]


def repondre(question, modele="llama3.2:3b"):
    extraits = recuperer(question)
    contexte = "\n\n".join(f"[{n}] ({src}) {txt}" for n, (src, txt, _) in enumerate(extraits, 1))
    consigne = ("Réponds uniquement à partir des extraits fournis et cite leurs numéros entre crochets. "
                "Si la réponse n'y figure pas, réponds : je ne sais pas.")
    reponse = ollama.chat(model=modele, options={"temperature": 0}, messages=[
        {"role": "system", "content": consigne},
        {"role": "user", "content": f"Extraits :\n{contexte}\n\nQuestion : {question}"},
    ])
    return reponse.message.content, extraits


if __name__ == "__main__":
    texte, extraits = repondre("Combien de jours de télétravail par semaine sont autorisés ?")
    print(texte)
    for src, _, score in extraits:
        print(f"{score:.3f}  {src}")
PY,
                'explanations' => [
                    ['title' => 'Importer les briques', 'explanation' => 'Path parcourt le dossier de documents, NumPy calcule les scores, sentence-transformers vectorise et ollama génère la réponse. Le modèle d’embeddings est chargé une fois au démarrage.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Découper un texte en morceaux', 'explanation' => 'range avance de taille moins chevauchement caractères à chaque pas : chaque morceau fait 800 caractères et reprend les 150 derniers du précédent, pour ne pas couper une information en deux sans qu’elle figure entière quelque part.', 'line_start' => 10, 'line_end' => 11],
                    ['title' => 'Indexer les documents', 'explanation' => 'Chaque fichier .txt du dossier documents est lu, découpé, et chaque morceau est rangé avec le nom de son fichier dans deux listes parallèles. Tous les morceaux sont ensuite vectorisés d’un coup. Pour un gros volume, on remplacerait la matrice par un index FAISS sauvegardé.', 'line_start' => 14, 'line_end' => 20],
                    ['title' => 'Récupérer les passages pertinents', 'explanation' => 'recuperer vectorise la question, calcule sa similarité avec tous les morceaux et renvoie les k meilleurs sous forme de triplets (fichier, texte, score). Cette fonction se teste seule : c’est la première chose à vérifier quand une réponse est mauvaise.', 'line_start' => 23, 'line_end' => 26],
                    ['title' => 'Générer une réponse fondée sur les extraits', 'explanation' => 'Les extraits sont numérotés et assemblés en un contexte. La consigne système impose de répondre à partir de ces seuls extraits, de citer les numéros et de dire « je ne sais pas » sinon. temperature à 0 limite les variations. La fonction renvoie la réponse et les extraits, pour pouvoir les afficher ou les évaluer.', 'line_start' => 29, 'line_end' => 38],
                    ['title' => 'Poser une question', 'explanation' => 'Le bloc if __name__ == "__main__" ne s’exécute que si le fichier est lancé directement : on peut ainsi importer recuperer et repondre depuis un autre script (celui de l’évaluation) sans poser la question d’exemple. On affiche la réponse puis la provenance de chaque extrait.', 'line_start' => 41, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'taille', 'role' => 'Longueur d’un morceau, en caractères.', 'effect_if_increased' => 'Plus de contexte par extrait, mais une similarité moins précise et un prompt plus long.', 'starting_value' => '500 à 1 000 caractères'],
                    ['name' => 'chevauchement', 'role' => 'Nombre de caractères repris d’un morceau au suivant.', 'effect_if_increased' => 'Moins de risque de couper une information, mais plus de morceaux redondants.', 'starting_value' => '10 à 20 % de la taille'],
                    ['name' => 'k', 'role' => 'Nombre d’extraits transmis au modèle.', 'effect_if_increased' => 'Plus de chances d’inclure le bon passage, mais plus de bruit et un contexte plus long.', 'starting_value' => '3 à 5'],
                    ['name' => 'modele', 'role' => 'LLM local qui rédige la réponse.', 'effect_if_increased' => 'Un modèle plus grand suit mieux la consigne de s’abstenir et de citer ses sources.', 'starting_value' => 'llama3.2:3b, puis un 7b ou 8b si les réponses sont imprécises'],
                ],
            ],
            [
                'slug' => 'python-langchain',
                'language' => 'python',
                'libraries' => ['langchain-community', 'langchain-text-splitters', 'langchain-huggingface', 'langchain-ollama', 'faiss'],
                'target_versions' => ['Python 3.12', 'langchain-core 0.3', 'langchain-community 0.3', 'langchain-huggingface 0.1', 'langchain-ollama 0.2', 'faiss-cpu 1.9'],
                'executed' => false,
                'code' => <<<'PY'
from langchain_community.document_loaders import DirectoryLoader, TextLoader
from langchain_community.vectorstores import FAISS
from langchain_core.prompts import ChatPromptTemplate
from langchain_huggingface import HuggingFaceEmbeddings
from langchain_ollama import ChatOllama
from langchain_text_splitters import RecursiveCharacterTextSplitter

# 1. Charger et découper les documents (découpage aux paragraphes et aux phrases si possible).
chargeur = DirectoryLoader("documents", glob="*.txt", loader_cls=TextLoader,
                           loader_kwargs={"encoding": "utf-8"})
decoupeur = RecursiveCharacterTextSplitter(chunk_size=800, chunk_overlap=150)
morceaux = decoupeur.split_documents(chargeur.load())

# 2. Vectoriser en local et ranger dans un index FAISS.
embeddings = HuggingFaceEmbeddings(
    model_name="sentence-transformers/paraphrase-multilingual-MiniLM-L12-v2",
    encode_kwargs={"normalize_embeddings": True},
)
base = FAISS.from_documents(morceaux, embeddings)
base.save_local("index_rag")
recuperateur = base.as_retriever(search_kwargs={"k": 4})

# 3. Modèle local et gabarit de prompt.
llm = ChatOllama(model="llama3.2:3b", temperature=0)
gabarit = ChatPromptTemplate.from_messages([
    ("system", "Réponds uniquement à partir du contexte. Si la réponse n'y est pas, "
               "réponds : je ne sais pas.\n\nContexte :\n{contexte}"),
    ("human", "{question}"),
])

# 4. Récupération puis génération.
question = "Combien de jours de télétravail par semaine sont autorisés ?"
extraits = recuperateur.invoke(question)
contexte = "\n\n".join(d.page_content for d in extraits)
reponse = (gabarit | llm).invoke({"contexte": contexte, "question": question})
print(reponse.content)
for d in extraits:
    print(d.metadata["source"])
PY,
                'explanations' => [
                    ['title' => 'Importer les composants LangChain', 'explanation' => 'LangChain est découpé en paquets : chargeurs et bases vectorielles dans langchain-community, gabarits dans langchain-core, embeddings Hugging Face et modèle Ollama dans leurs paquets dédiés, découpeurs dans langchain-text-splitters. Toutes ces briques tournent en local.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Charger et découper', 'explanation' => 'DirectoryLoader lit tous les .txt du dossier avec TextLoader et produit des objets Document (texte et métadonnées, dont le chemin du fichier). RecursiveCharacterTextSplitter coupe de préférence aux sauts de paragraphe, puis aux sauts de ligne, puis aux espaces, ce qui évite de couper au milieu d’un mot.', 'line_start' => 8, 'line_end' => 12],
                    ['title' => 'Construire l’index vectoriel', 'explanation' => 'HuggingFaceEmbeddings enveloppe le modèle sentence-transformers. FAISS.from_documents vectorise tous les morceaux et construit l’index ; save_local l’écrit sur disque (FAISS.load_local le relira). as_retriever en fait un objet qui renvoie les 4 morceaux les plus proches d’une question.', 'line_start' => 14, 'line_end' => 21],
                    ['title' => 'Préparer le modèle et le prompt', 'explanation' => 'ChatOllama se connecte au service Ollama local. ChatPromptTemplate définit les messages avec des emplacements entre accolades ({contexte}, {question}) remplis à chaque appel.', 'line_start' => 23, 'line_end' => 29],
                    ['title' => 'Interroger et afficher les sources', 'explanation' => 'invoke sur le récupérateur renvoie la liste des Document pertinents. Leur texte forme le contexte. L’opérateur | enchaîne le gabarit et le modèle : le gabarit rempli est envoyé au LLM. reponse.content contient le texte ; metadata["source"] donne le fichier d’origine de chaque extrait.', 'line_start' => 31, 'line_end' => 38],
                ],
                'parameters' => [
                    ['name' => 'chunk_size / chunk_overlap', 'role' => 'Taille des morceaux et chevauchement, en caractères.', 'effect_if_increased' => 'Des morceaux plus grands gardent plus de contexte mais rendent la récupération moins précise.', 'starting_value' => '800 et 150'],
                    ['name' => 'search_kwargs k', 'role' => 'Nombre de morceaux renvoyés par le récupérateur.', 'effect_if_increased' => 'Plus de contexte transmis, plus de bruit et un prompt plus long.', 'starting_value' => '4'],
                    ['name' => 'temperature (ChatOllama)', 'role' => 'Dosage du hasard dans la réponse.', 'effect_if_increased' => 'Des réponses plus libres, qui s’éloignent davantage des extraits.', 'starting_value' => '0'],
                ],
            ],
        ],
    ],

    // 7. Évaluer un système RAG.
    [
        'slug' => 'evaluer-rag',
        'title' => 'Évaluer un système RAG : récupération, fidélité, jeu de test',
        'level' => 'avance',
        'summary' => 'Mesurer un RAG avec un jeu de questions de référence : la récupération trouve-t-elle le bon document, la réponse contient-elle l’information attendue, reste-t-elle fidèle aux sources.',
        'principle' => 'Un RAG peut échouer à deux endroits : la récupération (les bons passages ne sont pas retrouvés) et la génération (le modèle répond mal ou invente malgré de bons passages). On l’évalue donc avec un jeu de test : une liste de questions réalistes, chacune avec le document qui contient la réponse et les éléments attendus dans la réponse, plus quelques questions sans réponse dans les documents. Côté récupération, on mesure le taux de succès (le bon document est-il parmi les k extraits ?) et son rang. Côté génération, on vérifie que la réponse contient les éléments attendus, que le système s’abstient quand il le doit, et qu’elle est fidèle aux sources (faithfulness) : chaque affirmation doit être appuyée par les extraits. Ce dernier critère se juge par un second LLM utilisé comme évaluateur (LLM-as-a-judge), de préférence différent de celui qui répond. La librairie Ragas automatise ces mesures (faithfulness, answer_relevancy, context_precision) ; la version codée ici montre ce qu’elles calculent, avec un modèle juge local.',
        'when_to_use' => [
            'Avant de mettre un RAG entre les mains d’utilisateurs, pour savoir s’il est assez fiable.',
            'Pour comparer deux réglages (taille des morceaux, modèle d’embeddings, LLM) sur les mêmes questions, au lieu de juger sur quelques essais.',
            'Après chaque modification des documents ou du code, comme un test de non-régression.',
        ],
        'when_to_avoid' => [
            'Vous n’avez pas encore de questions réalistes : commencez par en recueillir auprès des futurs utilisateurs, un jeu inventé mesure mal l’usage réel.',
            'Vous voulez une note définitive à partir d’un juge LLM seul : ses jugements sont imparfaits, vérifiez-en un échantillon à la main.',
            'Le jeu de test compte trois questions : les taux obtenus ne veulent rien dire, visez au moins une cinquantaine de questions.',
        ],
        'result_reading' => 'Le programme affiche un tableau avec une ligne par question : un début de question, source_trouvee (vrai si le bon fichier est parmi les extraits), rang (position du bon fichier, vide s’il n’est pas trouvé ou s’il n’y en a pas), reponse_complete (vrai si tous les éléments attendus figurent dans la réponse), abstention (vrai si le système a répondu « je ne sais pas ») et fidele (avis du juge). Pour la question sur le parking, absente des documents, la bonne ligne est abstention à vrai. Le dernier affichage donne les trois taux moyens, entre 0 et 1, sur l’ensemble du jeu. Lisez-les ensemble : une bonne récupération avec des réponses incomplètes désigne la génération ; une récupération faible désigne le découpage ou les embeddings. Une fidélité basse avec des réponses complètes signale un modèle qui ajoute des informations venues d’ailleurs. Les valeurs dépendent de vos documents ; c’est leur évolution d’un réglage à l’autre qui compte.',
        'report_sentence' => null,
        'common_errors' => [
            'Utiliser le même modèle pour répondre et pour juger : il a tendance à approuver ses propres réponses.',
            'Oublier les questions sans réponse dans les documents : on ne mesure alors jamais la capacité du système à s’abstenir.',
            'Vérifier les éléments attendus par une égalité stricte de texte : « 2 jours » et « deux jours » sont équivalents. Gardez des éléments courts ou faites juger par le LLM.',
            'Construire le jeu de test à partir des mêmes questions que celles utilisées pour régler le système : le score est alors trop optimiste.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-ia-generative', 'domaine-evaluation', 'objectif-industrialiser', 'etape-evaluer', 'outil-ollama', 'outil-pandas'],
        'variants' => [
            [
                'slug' => 'python-ollama',
                'language' => 'python',
                'libraries' => ['ollama', 'pandas'],
                'target_versions' => ['Python 3.12', 'ollama (Python) 0.4', 'pandas 2.2', 'Ollama 0.5'],
                'executed' => false,
                'code' => <<<'PY'
import json

import ollama
import pandas as pd

from rag_simple import repondre  # code de la fiche RAG, enregistré dans rag_simple.py

# Jeu de test : question, fichier qui contient la réponse, éléments attendus dans la réponse.
jeu_test = [
    {"question": "Combien de jours de télétravail par semaine sont autorisés ?",
     "source": "teletravail.txt", "attendu": ["2 jours"]},
    {"question": "Avant quelle date faut-il poser ses congés d'été ?",
     "source": "conges.txt", "attendu": ["31 mars"]},
    {"question": "Quel est le tarif du parking de l'entreprise ?",
     "source": None, "attendu": []},  # absent des documents : le système doit s'abstenir
]
schema_juge = {"type": "object", "properties": {"fidele": {"type": "boolean"}}, "required": ["fidele"]}


def juger(reponse, extraits):
    """Un second modèle vérifie que chaque affirmation est appuyée par les extraits."""
    contexte = "\n".join(txt for _, txt, _ in extraits)
    demande = (f"Contexte :\n{contexte}\n\nRéponse :\n{reponse}\n\n"
               "Chaque affirmation de la réponse est-elle appuyée par le contexte ? "
               "Une réponse « je ne sais pas » est fidèle. Réponds en JSON.")
    r = ollama.chat(model="qwen2.5:7b", messages=[{"role": "user", "content": demande}],
                    format=schema_juge, options={"temperature": 0})
    return json.loads(r.message.content)["fidele"]


lignes = []
for cas in jeu_test:
    reponse, extraits = repondre(cas["question"])
    fichiers = [src for src, _, _ in extraits]
    rang = fichiers.index(cas["source"]) + 1 if cas["source"] in fichiers else None
    lignes.append({
        "question": cas["question"][:35],
        "source_trouvee": cas["source"] is None or rang is not None,
        "rang": rang,
        "reponse_complete": all(a.lower() in reponse.lower() for a in cas["attendu"]),
        "abstention": "je ne sais pas" in reponse.lower(),
        "fidele": juger(reponse, extraits),
    })
resultats = pd.DataFrame(lignes)
print(resultats)
print(resultats[["source_trouvee", "reponse_complete", "fidele"]].mean().round(2))
PY,
                'explanations' => [
                    ['title' => 'Réutiliser le RAG à évaluer', 'explanation' => 'On importe la fonction repondre écrite dans la fiche RAG (version sans framework), enregistrée dans un fichier rag_simple.py placé dans le même dossier. Elle renvoie la réponse et les extraits utilisés, deux choses dont l’évaluation a besoin.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Écrire le jeu de test', 'explanation' => 'Chaque cas donne la question, le fichier qui contient la réponse et des éléments courts qui doivent apparaître dans une bonne réponse. Le troisième cas n’a pas de source : il vérifie que le système s’abstient. schema_juge décrit la réponse attendue du juge : un objet JSON avec un booléen fidele.', 'line_start' => 8, 'line_end' => 17],
                    ['title' => 'Faire juger la fidélité', 'explanation' => 'juger transmet à un second modèle local (qwen2.5:7b, différent de celui qui répond) le contexte et la réponse, et lui demande si chaque affirmation est appuyée par le contexte. format impose un JSON conforme au schéma, que json.loads transforme en dictionnaire.', 'line_start' => 20, 'line_end' => 28],
                    ['title' => 'Mesurer chaque cas', 'explanation' => 'Pour chaque question, on interroge le RAG puis on calcule les indicateurs. rang est la position du bon fichier parmi les extraits (1 pour le premier). source_trouvee est vraie quand il n’y a pas de source attendue ou que le bon fichier a été récupéré. reponse_complete vérifie, sans tenir compte des majuscules, que tous les éléments attendus sont présents.', 'line_start' => 31, 'line_end' => 43],
                    ['title' => 'Résumer les résultats', 'explanation' => 'Le DataFrame range une ligne par question. La moyenne d’une colonne de vrais et de faux donne un taux de réussite entre 0 et 1, arrondi à 2 décimales. Enregistrez ces résultats avec la date et les réglages pour suivre leur évolution.', 'line_start' => 44, 'line_end' => 46],
                ],
                'parameters' => [
                    ['name' => 'jeu_test', 'role' => 'Questions de référence avec leur source et leurs éléments attendus.', 'effect_if_increased' => 'Plus de questions, variées et réalistes, donnent des taux plus stables et plus représentatifs.', 'starting_value' => '50 questions, dont une dizaine sans réponse dans les documents'],
                    ['name' => 'Modèle juge', 'role' => 'LLM qui évalue la fidélité des réponses.', 'effect_if_increased' => 'Un juge plus grand se trompe moins souvent, mais l’évaluation est plus lente.', 'starting_value' => 'Un modèle différent et au moins aussi grand que celui qui répond'],
                    ['name' => 'k (dans recuperer)', 'role' => 'Nombre d’extraits récupérés, qui détermine le taux de succès de la récupération.', 'effect_if_increased' => 'Le taux source_trouvee augmente presque toujours, mais la génération reçoit plus de bruit.', 'starting_value' => '4'],
                ],
            ],
        ],
    ],

    // 8. Fine-tuning efficace.
    [
        'slug' => 'fine-tuning-lora-qlora',
        'title' => 'Fine-tuning efficace d’un LLM : LoRA et QLoRA',
        'level' => 'avance',
        'summary' => 'Adapter un LLM open source à vos exemples en n’entraînant que de petites matrices (LoRA), sur un modèle chargé en 4 bits (QLoRA), et savoir quand préférer le RAG.',
        'principle' => 'Le fine-tuning (ajustement fin) poursuit l’entraînement d’un modèle déjà pré-entraîné sur vos propres exemples de questions et de réponses. Modifier tous les milliards de paramètres demande des cartes graphiques très coûteuses. LoRA (Low-Rank Adaptation, adaptation de faible rang) gèle le modèle d’origine et ajoute, à côté de certaines couches, deux petites matrices dont le produit corrige les poids : on n’entraîne alors qu’environ 1 % des paramètres, et le résultat (l’adaptateur) ne pèse que quelques dizaines de mégaoctets. QLoRA va plus loin en chargeant le modèle gelé en 4 bits, ce qui permet d’ajuster un modèle de 7 milliards de paramètres sur une seule carte graphique de 16 à 24 Go. Le fine-tuning change surtout la manière de répondre (format, ton, vocabulaire du métier, type de tâche) ; il apprend mal des faits nouveaux et ne cite pas de sources. Pour répondre à partir de documents qui évoluent, le RAG est donc presque toujours le premier choix ; le fine-tuning vient ensuite, quand le prompt et le RAG ne suffisent plus.',
        'when_to_use' => [
            'Vous avez quelques centaines à quelques milliers d’exemples de bonnes réponses et voulez que le modèle en reproduise le format et le style à chaque fois.',
            'Un petit modèle ajusté doit remplacer un gros modèle sur une tâche précise (classification, extraction), pour aller plus vite sur votre matériel.',
            'Le prompt devient très long à force d’exemples et de consignes : le fine-tuning intègre ces habitudes dans le modèle.',
        ],
        'when_to_avoid' => [
            'Vous voulez que le modèle connaisse vos documents ou des informations qui changent : utilisez le RAG.',
            'Vous n’avez pas de carte graphique NVIDIA avec au moins 12 à 16 Go de mémoire : QLoRA s’appuie sur bitsandbytes et CUDA.',
            'Vous avez moins d’une centaine d’exemples, ou des exemples de qualité inégale : le modèle apprendra aussi les défauts.',
        ],
        'result_reading' => 'Au démarrage, print_trainable_parameters affiche une ligne du type « trainable params: … || all params: … || trainable%: … » : le pourcentage entraînable doit être petit, de l’ordre de 1 % ou moins ; s’il vaut 100 %, LoRA n’est pas appliqué. Pendant l’entraînement, le journal affiche toutes les 10 étapes la perte (loss) sur les données d’entraînement, qui doit diminuer, puis, à la fin de chaque époque, eval_loss sur les exemples mis de côté. Si la perte d’entraînement continue de baisser alors que eval_loss remonte, le modèle apprend par cœur : réduisez le nombre d’époques ou le taux d’apprentissage. Le dossier qwen-support-lora contient à la fin l’adaptateur (adapter_model.safetensors, quelques dizaines de Mo) et sa configuration, pas une copie complète du modèle. Jugez le résultat en comparant, sur des questions jamais vues, les réponses du modèle de base et du modèle ajusté.',
        'report_sentence' => null,
        'common_errors' => [
            'Fine-tuner pour apprendre des faits (tarifs, procédures) : le modèle les restitue mal et les mélange. Le RAG est fait pour cela.',
            'Ne garder aucun exemple de validation : impossible de voir le surapprentissage, fréquent avec peu de données.',
            'Utiliser un format de conversation différent de celui du modèle : passez des données au format messages, le gabarit de conversation du tokenizer sera appliqué correctement.',
            'Choisir un taux d’apprentissage de fine-tuning complet (1e-5) avec LoRA, ou l’inverse : LoRA supporte des taux plus élevés, de l’ordre de 1e-4 à 2e-4.',
            'Inclure des données personnelles dans les exemples : le modèle peut les ressortir mot pour mot. Anonymisez avant l’entraînement.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-ia-generative', 'domaine-deep-learning', 'objectif-traiter-texte', 'etape-entrainer', 'outil-hugging-face', 'outil-pytorch', 'outil-peft', 'outil-trl'],
        'variants' => [
            [
                'slug' => 'python-peft-trl',
                'language' => 'python',
                'libraries' => ['transformers', 'peft', 'trl', 'datasets', 'bitsandbytes', 'torch'],
                'target_versions' => ['Python 3.12', 'PyTorch 2.5', 'transformers 4.46', 'peft 0.13', 'trl 0.12', 'datasets 3.1', 'bitsandbytes 0.44'],
                'executed' => false,
                'code' => <<<'PY'
import torch
from datasets import load_dataset
from peft import LoraConfig
from transformers import AutoModelForCausalLM, AutoTokenizer, BitsAndBytesConfig
from trl import SFTConfig, SFTTrainer

# Exemples au format conversation, une ligne JSON par exemple :
# {"messages": [{"role": "user", "content": "..."}, {"role": "assistant", "content": "..."}]}
donnees = load_dataset("json", data_files="exemples_support.jsonl", split="train")
donnees = donnees.train_test_split(test_size=0.1, seed=42)

# QLoRA : le modèle de base est chargé en 4 bits (NF4) et reste gelé.
nom_modele = "Qwen/Qwen2.5-1.5B-Instruct"
quantif = BitsAndBytesConfig(load_in_4bit=True, bnb_4bit_quant_type="nf4",
                             bnb_4bit_compute_dtype=torch.bfloat16, bnb_4bit_use_double_quant=True)
tokenizer = AutoTokenizer.from_pretrained(nom_modele)
modele = AutoModelForCausalLM.from_pretrained(nom_modele, quantization_config=quantif, device_map="auto")

# LoRA : deux petites matrices de rang r ajoutées à toutes les couches linéaires.
lora = LoraConfig(r=16, lora_alpha=32, lora_dropout=0.05, target_modules="all-linear", task_type="CAUSAL_LM")

config = SFTConfig(
    output_dir="qwen-support-lora",
    num_train_epochs=3,
    per_device_train_batch_size=4,
    gradient_accumulation_steps=4,      # lot effectif de 16 exemples
    learning_rate=2e-4,
    logging_steps=10,
    eval_strategy="epoch",
    save_strategy="epoch",
    bf16=True,
    seed=42,
)
entraineur = SFTTrainer(model=modele, args=config, train_dataset=donnees["train"],
                        eval_dataset=donnees["test"], processing_class=tokenizer, peft_config=lora)
entraineur.model.print_trainable_parameters()
entraineur.train()
entraineur.save_model("qwen-support-lora")   # enregistre seulement l'adaptateur LoRA
PY,
                'explanations' => [
                    ['title' => 'Importer les librairies', 'explanation' => 'datasets lit les exemples, transformers charge le modèle, peft fournit LoRA, trl fournit SFTTrainer, un entraîneur prêt pour le fine-tuning supervisé (SFT, supervised fine-tuning) de modèles de conversation. bitsandbytes est utilisé en coulisse pour la quantification.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Charger et séparer les exemples', 'explanation' => 'Le fichier JSONL contient une conversation par ligne, au format messages (rôle et contenu). train_test_split met 10 % des exemples de côté pour la validation, avec une graine fixe. SFTTrainer reconnaît ce format et applique le gabarit de conversation du modèle.', 'line_start' => 7, 'line_end' => 10],
                    ['title' => 'Charger le modèle en 4 bits', 'explanation' => 'BitsAndBytesConfig demande un chargement en 4 bits au format NF4 (adapté aux poids des réseaux de neurones), avec des calculs en bfloat16 et une double quantification qui économise encore un peu de mémoire. device_map="auto" place le modèle sur la carte graphique.', 'line_start' => 12, 'line_end' => 17],
                    ['title' => 'Configurer LoRA', 'explanation' => 'r est le rang des petites matrices, lora_alpha un facteur d’échelle de leur effet (souvent 2 fois r), lora_dropout un peu de régularisation. target_modules="all-linear" place un adaptateur sur toutes les couches linéaires du transformer. task_type indique un modèle qui génère du texte.', 'line_start' => 19, 'line_end' => 20],
                    ['title' => 'Régler l’entraînement', 'explanation' => 'SFTConfig regroupe les réglages : 3 passages sur les données (époques), des lots de 4 exemples accumulés 4 fois avant chaque mise à jour, un taux d’apprentissage adapté à LoRA, un journal toutes les 10 étapes, une évaluation et une sauvegarde à chaque époque, des calculs en bfloat16 (bf16).', 'line_start' => 22, 'line_end' => 33],
                    ['title' => 'Entraîner et enregistrer l’adaptateur', 'explanation' => 'SFTTrainer combine modèle, données, tokenizer (processing_class) et configuration LoRA ; il prépare le modèle quantifié et y greffe les adaptateurs. print_trainable_parameters affiche la part de paramètres entraînés. train lance l’apprentissage. save_model n’écrit que l’adaptateur, que l’on rechargera au-dessus du modèle de base avec PeftModel.from_pretrained.', 'line_start' => 34, 'line_end' => 38],
                ],
                'parameters' => [
                    ['name' => 'r', 'role' => 'Rang des matrices LoRA, donc leur capacité d’adaptation.', 'effect_if_increased' => 'Plus de paramètres entraînés : adaptation plus fine, risque de surapprentissage et mémoire en hausse.', 'starting_value' => '8 ou 16'],
                    ['name' => 'lora_alpha', 'role' => 'Facteur d’échelle de la correction apportée par LoRA.', 'effect_if_increased' => 'La correction pèse plus fort, comme un taux d’apprentissage plus élevé.', 'starting_value' => '2 fois r'],
                    ['name' => 'learning_rate', 'role' => 'Taille des pas de mise à jour des adaptateurs.', 'effect_if_increased' => 'Apprentissage plus rapide mais instable ; trop haut, la perte remonte ou oscille.', 'starting_value' => '1e-4 à 2e-4'],
                    ['name' => 'num_train_epochs', 'role' => 'Nombre de passages sur les exemples.', 'effect_if_increased' => 'Le modèle colle davantage aux exemples, jusqu’à les apprendre par cœur.', 'starting_value' => '1 à 3'],
                    ['name' => 'per_device_train_batch_size × gradient_accumulation_steps', 'role' => 'Taille effective du lot d’exemples utilisé pour chaque mise à jour.', 'effect_if_increased' => 'Mises à jour plus stables ; un lot par carte plus grand demande plus de mémoire, l’accumulation non.', 'starting_value' => '4 × 4 = 16'],
                ],
            ],
        ],
    ],

    // 9. Agents et outils.
    [
        'slug' => 'agents-llm-outils',
        'title' => 'Agents LLM : appels d’outils et enchaînement d’étapes',
        'level' => 'avance',
        'summary' => 'Laisser un LLM local appeler des fonctions Python sûres pour obtenir des chiffres exacts, enchaîner plusieurs étapes dans une boucle bornée, et connaître les risques des agents.',
        'principle' => 'Un agent est un programme dans lequel le LLM décide des actions à mener. On lui décrit des outils (des fonctions avec leur nom, leurs paramètres et une description), et le modèle peut répondre, au lieu d’un texte, par un appel d’outil (function calling) : « appelle decrire_colonne avec colonne = longueur_petale ». C’est le programme, pas le modèle, qui exécute la fonction ; il renvoie le résultat au modèle sous forme d’un message, et le modèle décide de la suite : un autre appel ou la réponse finale. Cette boucle permet d’obtenir des chiffres exacts calculés par du code au lieu de chiffres inventés, et de traiter des demandes en plusieurs étapes. Elle comporte aussi des risques : le modèle peut appeler un outil avec de mauvais arguments, boucler sans fin, ou être manipulé par un texte malveillant contenu dans les données qu’il lit (injection de prompt). D’où trois règles : des outils en lecture seule et limités à ce qui est nécessaire, une liste blanche des fonctions exécutables, et un nombre maximal d’étapes.',
        'when_to_use' => [
            'Les réponses doivent s’appuyer sur des calculs exacts ou des données à jour (statistiques d’un fichier, état d’une commande, date du jour).',
            'La demande se décompose en étapes dont l’ordre dépend des résultats intermédiaires.',
            'Vous voulez une interface en langage naturel au-dessus de fonctions déjà écrites et testées.',
        ],
        'when_to_avoid' => [
            'L’enchaînement des étapes est toujours le même : un script classique, éventuellement avec un appel au LLM à un endroit précis, est plus fiable et plus facile à tester.',
            'Les outils peuvent modifier ou supprimer des données, envoyer des messages ou dépenser de l’argent sans validation humaine.',
            'Le modèle local est petit (moins de 7 milliards de paramètres) : il choisit souvent mal les outils et leurs arguments.',
        ],
        'result_reading' => 'Le programme affiche d’abord une ligne par appel d’outil, par exemple « Étape 1 : decrire_colonne({’colonne’: ’longueur_petale’}) » puis « Étape 1 : compter_espece({’espece’: ’setosa’}) » ; le modèle peut demander les deux outils dans la même étape ou en deux étapes. Vient ensuite la réponse finale en français, qui doit reprendre les chiffres renvoyés par les outils : une longueur moyenne de pétale calculée sur les 150 fleurs du fichier, et 50 fleurs pour setosa. Comparez toujours ces chiffres à ceux renvoyés par les outils : s’ils diffèrent, le modèle a réécrit ou inventé. Si une ligne affiche une erreur (colonne inconnue, argument inattendu), le modèle a reçu ce message et peut se corriger à l’étape suivante. Le message « Arrêt : nombre maximal d’étapes atteint » signale une boucle : simplifiez la demande ou utilisez un modèle plus grand.',
        'report_sentence' => null,
        'common_errors' => [
            'Exécuter directement du code ou des commandes produits par le modèle (eval, exec, shell) : n’exécutez que des fonctions d’une liste blanche, avec des arguments contrôlés.',
            'Oublier la limite d’étapes : un modèle qui n’obtient pas ce qu’il veut peut rappeler le même outil indéfiniment.',
            'Écrire des descriptions d’outils vagues : le modèle choisit l’outil et ses arguments d’après la docstring, soyez précis sur le rôle et les valeurs attendues.',
            'Faire confiance au texte lu par l’agent (pages web, courriels, documents) : il peut contenir des instructions malveillantes. Ne donnez pas d’outils sensibles à un agent qui lit des contenus extérieurs.',
            'Ne pas journaliser les appels : sans trace des étapes, impossible de comprendre une réponse fausse.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-ia-generative', 'objectif-industrialiser', 'etape-deployer', 'outil-ollama', 'outil-pandas'],
        'variants' => [
            [
                'slug' => 'python-ollama',
                'language' => 'python',
                'libraries' => ['ollama', 'pandas'],
                'target_versions' => ['Python 3.12', 'ollama (Python) 0.5', 'pandas 2.2', 'Ollama 0.6'],
                'executed' => false,
                'code' => <<<'PY'
import ollama
import pandas as pd

donnees = pd.read_csv("iris.csv")
colonnes_numeriques = list(donnees.select_dtypes("number").columns)


def decrire_colonne(colonne: str) -> str:
    """Donne la moyenne, le minimum et le maximum d'une colonne numérique de iris.csv.

    Args:
        colonne: nom exact de la colonne, par exemple longueur_petale
    """
    if colonne not in colonnes_numeriques:
        return f"Colonne inconnue. Colonnes possibles : {colonnes_numeriques}"
    s = donnees[colonne]
    return f"moyenne={s.mean():.2f}, min={s.min()}, max={s.max()}"


def compter_espece(espece: str) -> str:
    """Compte les fleurs d'une espèce (setosa, versicolor ou virginica) dans iris.csv."""
    return str(int((donnees["espece"] == espece).sum()))


outils = {"decrire_colonne": decrire_colonne, "compter_espece": compter_espece}  # liste blanche
messages = [
    {"role": "system", "content": "Tu réponds en français. Utilise les outils pour tout chiffre, n'invente rien."},
    {"role": "user", "content": "Quelle est la longueur moyenne des pétales, et combien y a-t-il de setosa ?"},
]
for etape in range(1, 6):  # garde-fou : 5 tours au maximum
    reponse = ollama.chat(model="qwen2.5:7b", messages=messages, tools=list(outils.values()),
                          options={"temperature": 0})
    messages.append(reponse.message)
    if not reponse.message.tool_calls:  # plus aucun outil demandé : c'est la réponse finale
        print(reponse.message.content)
        break
    for appel in reponse.message.tool_calls:
        nom, arguments = appel.function.name, appel.function.arguments
        print(f"Étape {etape} : {nom}({arguments})")
        try:
            resultat = outils[nom](**arguments)
        except (KeyError, TypeError) as erreur:  # outil inconnu ou mauvais arguments
            resultat = f"Erreur : {erreur}"
        messages.append({"role": "tool", "content": resultat, "tool_name": nom})
else:
    print("Arrêt : nombre maximal d'étapes atteint sans réponse finale.")
PY,
                'explanations' => [
                    ['title' => 'Charger les données que les outils exploiteront', 'explanation' => 'Les outils travaillent sur le fichier iris.csv, lu une fois avec pandas. La liste des colonnes numériques sert à contrôler les arguments reçus.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Écrire des outils sûrs et bien décrits', 'explanation' => 'Chaque outil est une fonction Python ordinaire, en lecture seule, avec des annotations de type et une docstring. La librairie ollama en tire automatiquement la description envoyée au modèle : nom, rôle, paramètres (section Args). decrire_colonne vérifie son argument et renvoie un message clair en cas d’erreur, que le modèle pourra lire pour se corriger. Les outils renvoient du texte, le format attendu dans les messages.', 'line_start' => 8, 'line_end' => 22],
                    ['title' => 'Déclarer la liste blanche et la demande', 'explanation' => 'Le dictionnaire outils associe chaque nom à sa fonction : seules ces fonctions pourront être exécutées. La conversation commence par une consigne système (utiliser les outils pour les chiffres) et la question de l’utilisateur, qui demande deux informations.', 'line_start' => 25, 'line_end' => 29],
                    ['title' => 'La boucle de l’agent', 'explanation' => 'À chaque tour, le modèle reçoit toute la conversation et la description des outils (tools). Sa réponse est ajoutée à l’historique. Si elle ne contient aucun appel d’outil (tool_calls vide), c’est la réponse finale : on l’affiche et on sort de la boucle. range(1, 6) limite l’agent à 5 tours.', 'line_start' => 30, 'line_end' => 36],
                    ['title' => 'Exécuter les appels demandés', 'explanation' => 'Pour chaque appel, on lit le nom de l’outil et ses arguments (un dictionnaire), on les affiche pour garder une trace, puis on exécute la fonction trouvée dans la liste blanche. Un nom inconnu (KeyError) ou des arguments inattendus (TypeError) produisent un message d’erreur au lieu d’arrêter le programme. Le résultat est renvoyé au modèle avec le rôle tool.', 'line_start' => 37, 'line_end' => 44],
                    ['title' => 'Signaler l’arrêt forcé', 'explanation' => 'Le else d’une boucle for ne s’exécute que si la boucle s’est terminée sans break, donc ici si le modèle n’a jamais donné de réponse finale en 5 tours.', 'line_start' => 45, 'line_end' => 46],
                ],
                'parameters' => [
                    ['name' => 'tools', 'role' => 'Liste des fonctions proposées au modèle.', 'effect_if_increased' => 'Plus d’outils élargissent les possibilités, mais le modèle se trompe plus souvent de fonction ; gardez peu d’outils, bien distincts.', 'starting_value' => '2 à 5 outils'],
                    ['name' => 'range(1, 6) (nombre maximal d’étapes)', 'role' => 'Garde-fou contre les boucles sans fin.', 'effect_if_increased' => 'Permet des demandes plus longues, mais augmente le temps et le risque d’errance.', 'starting_value' => '5'],
                    ['name' => 'model', 'role' => 'LLM local qui choisit les outils.', 'effect_if_increased' => 'Un modèle plus grand choisit mieux les outils et leurs arguments.', 'starting_value' => 'qwen2.5:7b ou llama3.1:8b, deux familles entraînées aux appels d’outils'],
                    ['name' => 'temperature', 'role' => 'Dosage du hasard.', 'effect_if_increased' => 'Des choix d’outils moins prévisibles.', 'starting_value' => '0'],
                ],
            ],
        ],
    ],

    // 10. Génération d'images.
    [
        'slug' => 'generation-images-diffusion',
        'title' => 'Génération d’images : GAN, VAE et modèles de diffusion',
        'level' => 'avance',
        'summary' => 'Comprendre les trois grandes familles de modèles génératifs d’images (GAN, autoencodeurs variationnels, diffusion) et générer une image en local avec diffusers.',
        'principle' => 'Un modèle génératif apprend à produire de nouvelles images qui ressemblent à celles de son jeu d’entraînement. Un GAN (Generative Adversarial Network, réseau antagoniste génératif) met en concurrence deux réseaux : un générateur fabrique des images à partir de bruit, un discriminateur tente de les distinguer des vraies ; chacun progresse grâce à l’autre, mais l’entraînement est instable. Un VAE (Variational Autoencoder, autoencodeur variationnel) compresse une image en un petit vecteur (l’espace latent), puis la reconstruit ; en tirant un vecteur au hasard dans cet espace, on obtient une image nouvelle, souvent un peu floue. Un modèle de diffusion apprend à retirer progressivement du bruit : à l’entraînement, on ajoute du bruit aux images par petites étapes et le réseau apprend à prédire ce bruit ; à la génération, on part d’un bruit pur et on le débruite pas à pas, guidé par un texte. Stable Diffusion combine les deux dernières idées : la diffusion se fait dans l’espace latent d’un VAE, ce qui la rend assez légère pour une carte graphique grand public. Le guidage (guidance) règle à quel point l’image doit suivre le texte.',
        'when_to_use' => [
            'Vous voulez comprendre les principes des modèles génératifs d’images avant de les utiliser ou de les évaluer.',
            'Vous avez besoin d’illustrations, de maquettes ou de variations d’images sans envoyer vos descriptions à un service en ligne.',
            'Vous voulez produire des images d’entraînement supplémentaires pour un modèle de vision (en vérifiant qu’elles sont réalistes).',
        ],
        'when_to_avoid' => [
            'Vous n’avez pas de carte graphique : sur processeur, une image prend plusieurs minutes, et l’entraînement d’un modèle est hors de portée.',
            'Vous voulez représenter une personne réelle, une marque ou une œuvre protégée : les questions de droit à l’image et de propriété intellectuelle priment.',
            'Vous avez besoin d’une image exacte (schéma technique, graphique de données) : un outil de dessin ou de visualisation est plus fiable.',
        ],
        'result_reading' => 'Le programme ne produit pas de tableau : il enregistre quatre fichiers PNG de 512 × 512 pixels et affiche une ligne par image avec le nombre de pas et le guidage. Ouvrez-les côte à côte. Avec 5 pas, l’image est esquissée, avec des zones floues ou des détails incohérents ; avec 25 pas, elle est nette. À graine égale, les images à 25 pas ont une composition proche, car elles partent du même bruit. Un guidage faible (2.0) donne une image plus libre, qui respecte moins l’invite ; un guidage fort (12.0) suit l’invite de près mais avec des couleurs souvent saturées. Si une image est entièrement noire, le filtre de sécurité intégré au pipeline l’a bloquée. Si la génération sur carte graphique produit une erreur de mémoire, réduisez la taille de l’image ou activez pipe.enable_attention_slicing().',
        'report_sentence' => null,
        'common_errors' => [
            'Écrire l’invite en français avec un modèle dont l’encodeur de texte a été entraîné en anglais : l’image suit mal la description.',
            'Croire qu’augmenter le nombre de pas améliore toujours l’image : au-delà de 25 à 50 pas avec un bon planificateur, le gain est faible et le temps double.',
            'Oublier de fixer la graine du générateur : impossible de reproduire une image ou de comparer deux réglages.',
            'Ignorer la licence du modèle et les droits sur les images d’entraînement : vérifiez les conditions avant un usage commercial.',
            'Utiliser des images générées comme données d’entraînement sans contrôle : elles peuvent contenir des défauts que le modèle apprendra.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-ia-generative', 'domaine-deep-learning', 'objectif-traiter-images', 'etape-entrainer', 'outil-diffusers', 'outil-pytorch', 'outil-hugging-face'],
        'variants' => [
            [
                'slug' => 'python-diffusers',
                'language' => 'python',
                'libraries' => ['diffusers', 'torch', 'transformers'],
                'target_versions' => ['Python 3.12', 'diffusers 0.31', 'PyTorch 2.5', 'transformers 4.46'],
                'executed' => false,
                'code' => <<<'PY'
import torch
from diffusers import DPMSolverMultistepScheduler, StableDiffusionPipeline

# Carte graphique NVIDIA si disponible (quelques secondes par image), sinon processeur (minutes).
appareil = "cuda" if torch.cuda.is_available() else "cpu"
precision = torch.float16 if appareil == "cuda" else torch.float32

# Modèle à poids ouverts (licence CreativeML OpenRAIL-M), environ 4 Go téléchargés une fois.
pipe = StableDiffusionPipeline.from_pretrained(
    "stable-diffusion-v1-5/stable-diffusion-v1-5", torch_dtype=precision
)
pipe.scheduler = DPMSolverMultistepScheduler.from_config(pipe.scheduler.config)
pipe = pipe.to(appareil)

# L'encodeur de texte de ce modèle a été entraîné en anglais : l'invite est en anglais.
invite = "a lighthouse on a cliff at sunset, watercolor painting"
invite_negative = "blurry, low quality, text, watermark"

# Même graine, nombre de pas et force du guidage différents : comparez les images.
for pas, guidage in [(5, 7.5), (25, 7.5), (25, 2.0), (25, 12.0)]:
    generateur = torch.Generator(device=appareil).manual_seed(42)
    image = pipe(
        invite,
        negative_prompt=invite_negative,
        num_inference_steps=pas,
        guidance_scale=guidage,
        height=512,
        width=512,
        generator=generateur,
    ).images[0]
    image.save(f"phare_{pas}pas_guidage{guidage}.png")
    print("Image enregistrée :", pas, "pas, guidage", guidage)
PY,
                'explanations' => [
                    ['title' => 'Choisir le matériel et la précision', 'explanation' => 'torch.cuda.is_available() teste la présence d’une carte graphique NVIDIA utilisable. Sur carte graphique, les calculs en float16 (demi-précision) divisent la mémoire par deux ; sur processeur, on reste en float32, car le float16 y est mal pris en charge.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Charger le pipeline de diffusion', 'explanation' => 'StableDiffusionPipeline rassemble les trois réseaux : l’encodeur de texte (CLIP), le U-Net qui prédit le bruit, et le VAE qui passe de l’espace latent à l’image. Les poids sont téléchargés une fois depuis le Hub Hugging Face puis lus en cache. Le planificateur (scheduler) DPMSolverMultistep calcule chaque pas de débruitage et donne de bonnes images en 20 à 25 pas. to(appareil) déplace le tout sur la carte graphique ou le processeur.', 'line_start' => 8, 'line_end' => 13],
                    ['title' => 'Rédiger l’invite', 'explanation' => 'L’invite décrit l’image voulue ; l’invite négative liste ce que l’on veut éviter (flou, texte, filigrane). Le guidage pousse l’image loin de l’invite négative et vers l’invite.', 'line_start' => 15, 'line_end' => 17],
                    ['title' => 'Fixer la graine à chaque image', 'explanation' => 'La boucle parcourt quatre réglages. Pour chacun, un générateur est recréé avec la graine 42 : toutes les images partent du même bruit initial, si bien que seules les différences de réglage expliquent les écarts.', 'line_start' => 19, 'line_end' => 21],
                    ['title' => 'Générer et enregistrer', 'explanation' => 'L’appel du pipeline encode le texte, tire un bruit latent, le débruite pendant num_inference_steps pas en suivant le guidage, puis le VAE décode le résultat en image. images[0] est un objet image PIL, enregistré en PNG avec un nom qui rappelle les réglages.', 'line_start' => 22, 'line_end' => 32],
                ],
                'parameters' => [
                    ['name' => 'num_inference_steps', 'role' => 'Nombre de pas de débruitage.', 'effect_if_increased' => 'Image plus détaillée et plus propre, temps de calcul proportionnel ; le gain devient faible au-delà de 25 à 50 pas.', 'starting_value' => '25'],
                    ['name' => 'guidance_scale', 'role' => 'Force avec laquelle l’image doit suivre l’invite.', 'effect_if_increased' => 'Image plus fidèle au texte, mais moins naturelle et plus saturée au-delà de 10 à 12.', 'starting_value' => '7.5'],
                    ['name' => 'negative_prompt', 'role' => 'Défauts ou éléments à éviter.', 'effect_if_increased' => 'Une liste plus longue écarte plus de défauts, mais peut appauvrir l’image.', 'starting_value' => 'blurry, low quality, text, watermark'],
                    ['name' => 'manual_seed', 'role' => 'Graine du bruit initial.', 'effect_if_increased' => 'Changer la graine change la composition de l’image ; la garder permet de comparer des réglages.', 'starting_value' => '42'],
                    ['name' => 'height / width', 'role' => 'Taille de l’image, multiple de 8.', 'effect_if_increased' => 'Plus de mémoire et de temps ; ce modèle a été entraîné en 512 × 512, les grandes tailles produisent des répétitions.', 'starting_value' => '512'],
                ],
            ],
        ],
    ],

    // 11. Données synthétiques.
    [
        'slug' => 'donnees-synthetiques',
        'title' => 'Données synthétiques tabulaires : SDV et synthpop',
        'level' => 'avance',
        'summary' => 'Générer un jeu de données tabulaire artificiel qui reproduit les distributions et les liaisons d’un jeu réel, puis contrôler sa ressemblance et l’absence de lignes recopiées.',
        'principle' => 'Des données synthétiques sont des lignes fabriquées par un modèle qui a appris la structure d’un jeu réel : la distribution de chaque colonne et les liaisons entre colonnes. Elles servent à partager un jeu de données sans exposer les vraies lignes, à tester un programme ou à former des étudiants. En Python, SDV (Synthetic Data Vault) propose plusieurs générateurs : la copule gaussienne (GaussianCopula), rapide, modélise chaque colonne séparément puis leurs corrélations ; CTGAN, un GAN adapté aux tableaux, capte des liaisons plus complexes mais demande plus de données et de temps. En R, synthpop génère les colonnes l’une après l’autre, chacune prédite à partir des précédentes, souvent par des arbres de décision (CART). Deux contrôles sont indispensables : l’utilité (les statistiques et les modèles calculés sur les données synthétiques ressemblent-ils à ceux des données réelles ?) et la confidentialité (aucune ligne réelle ne doit être recopiée, surtout une ligne rare qui permettrait d’identifier quelqu’un). Les règles métier (un chiffre d’affaires égal à quantité × prix) ne sont pas apprises exactement : recalculez-les après la génération.',
        'when_to_use' => [
            'Vous devez partager un jeu de données avec un prestataire, des étudiants ou une autre équipe sans transmettre les vraies lignes.',
            'Vous voulez tester un programme, un tableau de bord ou une chaîne de traitement avec des données de forme réaliste.',
            'Vous voulez illustrer une méthode avec un jeu qui ressemble à vos données sans en révéler les valeurs exactes.',
        ],
        'when_to_avoid' => [
            'Vous voulez tirer des conclusions sur la population réelle : les estimations sur données synthétiques sont approximatives, analysez les vraies données.',
            'Le jeu réel est très petit (quelques dizaines de lignes) : le générateur recopie ou extrapole mal, et le risque d’identification est élevé.',
            'Les données contiennent des informations très sensibles : la synthèse réduit le risque sans l’annuler, une analyse de confidentialité formelle (confidentialité différentielle) est alors nécessaire.',
        ],
        'result_reading' => 'En Python, le premier affichage est le dictionnaire des métadonnées : vérifiez le type détecté pour chaque colonne (date en datetime, magasin et categorie en categorical, quantite et prix_unitaire en numerical) ; corrigez-le s’il est faux. synthetiques.head() montre 5 lignes inventées, au même format que le fichier réel, avec un chiffre d’affaires recalculé. run_diagnostic affiche un score de validité qui doit être proche de 100 % (types et bornes respectés). evaluate_quality affiche un score global entre 0 et 100 %, puis le détail par colonne (Column Shapes) : un score proche de 1 indique une distribution bien reproduite, un score bas désigne la colonne à examiner. Le nombre de lignes réelles recopiées doit être 0 ; sinon, retirez ces lignes. En R, compare affiche, pour chaque variable, des histogrammes ou diagrammes en barres côte à côte (observé et synthétique) et un tableau d’indicateurs ; utility.gen affiche une mesure (pMSE) d’autant plus petite que le réel et le synthétique sont difficiles à distinguer ; replicated.uniques indique combien de lignes uniques du jeu réel ont été reproduites à l’identique.',
        'report_sentence' => 'Un jeu synthétique de 500 lignes a été généré à partir des données de ventes avec une copule gaussienne (SDV) ; sa qualité a été contrôlée par la comparaison des distributions et aucune ligne réelle n’y est recopiée.',
        'common_errors' => [
            'Considérer les données synthétiques comme anonymes par nature : une ligne rare reproduite de près peut suffire à identifier une personne. Vérifiez les copies et les quasi-copies.',
            'Laisser le générateur produire des colonnes calculées (totaux, ratios) : les règles ne sont pas respectées exactement. Recalculez-les après génération.',
            'Ne pas vérifier les types détectés : un code postal pris pour un nombre est généré avec des valeurs décimales absurdes.',
            'Juger la qualité colonne par colonne seulement : les liaisons entre colonnes peuvent être perdues alors que chaque distribution semble parfaite.',
            'Publier les données synthétiques sans dire qu’elles le sont : précisez-le dans le nom du fichier et la documentation.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-ia-generative', 'domaine-ethique', 'objectif-collecter', 'etape-preparer', 'outil-sdv', 'outil-synthpop', 'outil-pandas'],
        'variants' => [
            [
                'slug' => 'python-sdv',
                'language' => 'python',
                'libraries' => ['sdv', 'pandas'],
                'target_versions' => ['Python 3.12', 'SDV 1.17', 'pandas 2.2'],
                'executed' => false,
                'code' => <<<'PY'
import pandas as pd
from sdv.evaluation.single_table import evaluate_quality, run_diagnostic
from sdv.metadata import Metadata
from sdv.single_table import GaussianCopulaSynthesizer

reelles = pd.read_csv("ventes_magasins.csv", sep=";", decimal=",", encoding="utf-8")
reelles["date"] = pd.to_datetime(reelles["date"], format="%d/%m/%Y")
reelles = reelles.drop(columns="chiffre_affaires")  # colonne calculée : on la recalculera

# 1. Métadonnées : type de chaque colonne (catégorielle, numérique, date), détecté puis vérifié.
metadonnees = Metadata.detect_from_dataframe(reelles, table_name="ventes")
print(metadonnees.to_dict())

# 2. Apprendre la loi de chaque colonne et leurs liaisons (copule gaussienne), puis générer.
synthetiseur = GaussianCopulaSynthesizer(metadonnees, enforce_min_max_values=True, enforce_rounding=True)
synthetiseur.fit(reelles)
synthetiques = synthetiseur.sample(num_rows=500)

# 3. Contrôles : validité technique, puis ressemblance des distributions et des liaisons.
diagnostic = run_diagnostic(reelles, synthetiques, metadonnees)
qualite = evaluate_quality(reelles, synthetiques, metadonnees)
print(qualite.get_details("Column Shapes"))

# 4. Confidentialité : aucune ligne réelle ne doit être recopiée telle quelle.
copies = synthetiques.merge(reelles, how="inner")
print("Lignes réelles recopiées :", len(copies))

# 5. Règle métier recalculée, puis export avec le même format que le fichier d'origine.
synthetiques["chiffre_affaires"] = (synthetiques["quantite"] * synthetiques["prix_unitaire"]).round(2)
print(synthetiques.head())
synthetiques.to_csv("ventes_synthetiques.csv", sep=";", decimal=",", index=False)
PY,
                'explanations' => [
                    ['title' => 'Charger les données réelles', 'explanation' => 'Le fichier utilise le point-virgule comme séparateur et la virgule comme décimale. La date est convertie en vrai type date pour que SDV la traite comme telle. Le chiffre d’affaires, simple produit de deux colonnes, est retiré : il sera recalculé.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Décrire la table', 'explanation' => 'detect_from_dataframe devine le type de chaque colonne (sdtype : categorical, numerical, datetime…). to_dict affiche le résultat pour le vérifier ; une erreur se corrige avec metadonnees.update_column.', 'line_start' => 10, 'line_end' => 12],
                    ['title' => 'Entraîner le générateur et produire des lignes', 'explanation' => 'GaussianCopulaSynthesizer apprend la distribution de chaque colonne puis leurs corrélations. enforce_min_max_values garde les valeurs générées entre le minimum et le maximum observés ; enforce_rounding reproduit le nombre de décimales. sample produit autant de lignes que demandé, ici 500.', 'line_start' => 14, 'line_end' => 17],
                    ['title' => 'Contrôler la validité et la qualité', 'explanation' => 'run_diagnostic vérifie que les données sont techniquement valides (types, bornes, catégories connues) et affiche un score. evaluate_quality compare les distributions de chaque colonne et les liaisons entre paires de colonnes, puis affiche un score global ; get_details détaille le score par colonne.', 'line_start' => 19, 'line_end' => 22],
                    ['title' => 'Vérifier l’absence de copies', 'explanation' => 'Une jointure interne sur toutes les colonnes communes ne garde que les lignes synthétiques strictement identiques à une ligne réelle. Leur nombre doit être nul.', 'line_start' => 24, 'line_end' => 26],
                    ['title' => 'Recalculer la règle métier et exporter', 'explanation' => 'Le chiffre d’affaires est recalculé ligne par ligne, ce qui garantit la cohérence. Le fichier est écrit avec le même séparateur et la même décimale que l’original ; nommez-le clairement comme synthétique.', 'line_start' => 28, 'line_end' => 31],
                ],
                'parameters' => [
                    ['name' => 'num_rows', 'role' => 'Nombre de lignes synthétiques à générer.', 'effect_if_increased' => 'Plus de lignes ne créent pas d’information nouvelle : elles reproduisent la même structure apprise.', 'starting_value' => 'Le nombre de lignes du jeu réel, ou plus pour des tests de charge'],
                    ['name' => 'Générateur (GaussianCopula, CTGAN)', 'role' => 'Méthode qui apprend la structure des données.', 'effect_if_increased' => 'CTGANSynthesizer capte des liaisons non linéaires, mais il est plus lent et demande des milliers de lignes.', 'starting_value' => 'GaussianCopulaSynthesizer'],
                    ['name' => 'enforce_min_max_values', 'role' => 'Interdit les valeurs hors de l’intervalle observé.', 'effect_if_increased' => 'À False, des valeurs extrêmes nouvelles peuvent apparaître, parfois impossibles (quantité négative).', 'starting_value' => 'True'],
                    ['name' => 'enforce_rounding', 'role' => 'Respecte le nombre de décimales des colonnes réelles.', 'effect_if_increased' => 'À False, des quantités décimales peuvent apparaître.', 'starting_value' => 'True'],
                ],
            ],
            [
                'slug' => 'r-synthpop',
                'language' => 'r',
                'libraries' => ['synthpop'],
                'target_versions' => ['R 4.4', 'synthpop 1.8'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(synthpop))

brutes <- read.csv2("ventes_magasins.csv", fileEncoding = "UTF-8")
# synthpop travaille sur des facteurs et des nombres : la date devient un numéro de mois,
# et le chiffre d'affaires, colonne calculée, est laissé de côté.
reelles <- data.frame(
  mois = as.integer(format(as.Date(brutes$date, format = "%d/%m/%Y"), "%m")),
  magasin = factor(brutes$magasin),
  categorie = factor(brutes$categorie),
  quantite = brutes$quantite,
  prix_unitaire = brutes$prix_unitaire
)

# Arbres de décision (CART) colonne par colonne, dans l'ordre du tableau.
synth <- syn(reelles, method = "cart", m = 1, k = 500, seed = 42)
synthetiques <- synth$syn
synthetiques$chiffre_affaires <- round(synthetiques$quantite * synthetiques$prix_unitaire, 2)
print(head(synthetiques))

# Comparer les distributions réelles et synthétiques, variable par variable.
print(compare(synth, reelles, vars = c("magasin", "quantite", "prix_unitaire")))

# Utilité globale : un modèle arrive-t-il à distinguer le réel du synthétique ?
print(utility.gen(synth, reelles))

# Confidentialité : lignes uniques du jeu réel reproduites à l'identique.
print(replicated.uniques(synth, reelles))

write.csv2(synthetiques, "ventes_synthetiques.csv", row.names = FALSE)
RCODE,
                'explanations' => [
                    ['title' => 'Charger et préparer les données', 'explanation' => 'read.csv2 lit un fichier à séparateur point-virgule et décimale virgule. Le tableau reelles ne garde que des colonnes que synthpop sait générer : un mois entier extrait de la date, deux facteurs (magasin, categorie) et deux nombres. Le chiffre d’affaires est exclu car il se recalcule.', 'line_start' => 1, 'line_end' => 12],
                    ['title' => 'Générer le jeu synthétique', 'explanation' => 'syn génère les colonnes l’une après l’autre : la première par tirage dans sa distribution, chacune des suivantes par un arbre CART qui la prédit à partir des précédentes. m = 1 produit un seul jeu, k = 500 lignes, seed fixe le hasard. Le résultat se trouve dans synth$syn ; on y recalcule le chiffre d’affaires.', 'line_start' => 14, 'line_end' => 18],
                    ['title' => 'Comparer les distributions', 'explanation' => 'compare met côte à côte, pour chaque variable choisie, la distribution observée et la distribution synthétique, sous forme de graphiques et d’un tableau.', 'line_start' => 20, 'line_end' => 21],
                    ['title' => 'Mesurer l’utilité globale', 'explanation' => 'utility.gen entraîne un modèle chargé de deviner si une ligne est réelle ou synthétique. Plus il échoue, plus les deux jeux se ressemblent ; la mesure pMSE résume cet échec.', 'line_start' => 23, 'line_end' => 24],
                    ['title' => 'Contrôler la confidentialité et exporter', 'explanation' => 'replicated.uniques compte les lignes uniques du jeu réel (les plus identifiantes) qui réapparaissent à l’identique dans le jeu synthétique. write.csv2 exporte au même format que le fichier d’origine.', 'line_start' => 26, 'line_end' => 29],
                ],
                'parameters' => [
                    ['name' => 'method', 'role' => 'Méthode de génération de chaque colonne.', 'effect_if_increased' => '"parametric" utilise des modèles statistiques classiques (régressions), plus lisses mais moins souples que "cart".', 'starting_value' => '"cart"'],
                    ['name' => 'k', 'role' => 'Nombre de lignes du jeu synthétique.', 'effect_if_increased' => 'Plus de lignes, même structure apprise.', 'starting_value' => 'nrow(reelles) par défaut'],
                    ['name' => 'm', 'role' => 'Nombre de jeux synthétiques indépendants produits.', 'effect_if_increased' => 'Plusieurs jeux permettent de mesurer la variabilité due à la synthèse.', 'starting_value' => '1'],
                    ['name' => 'seed', 'role' => 'Graine du hasard pour reproduire la génération.', 'effect_if_increased' => 'Une autre graine donne un autre jeu de même structure.', 'starting_value' => '42'],
                ],
            ],
        ],
    ],
];

$liens = [
    ['fonctionnement-llm', 'nlp-transformers-attention', 'precedente'],
    ['fonctionnement-llm', 'perceptron-multicouche', 'precedente'],
    ['fonctionnement-llm', 'llm-local-ollama', 'suivante'],
    ['llm-local-ollama', 'fonctionnement-llm', 'precedente'],
    ['llm-local-ollama', 'prompt-engineering', 'suivante'],
    ['prompt-engineering', 'llm-local-ollama', 'precedente'],
    ['prompt-engineering', 'embeddings-recherche-semantique', 'suivante'],
    ['prompt-engineering', 'fine-tuning-lora-qlora', 'alternative'],
    ['prompt-engineering', 'nlp-classification-textes', 'alternative'],
    ['embeddings-recherche-semantique', 'nlp-plongements-mots', 'precedente'],
    ['embeddings-recherche-semantique', 'distances-similarites', 'precedente'],
    ['embeddings-recherche-semantique', 'nlp-representer-texte-tfidf', 'alternative'],
    ['embeddings-recherche-semantique', 'bases-vectorielles', 'suivante'],
    ['bases-vectorielles', 'embeddings-recherche-semantique', 'precedente'],
    ['bases-vectorielles', 'rag-documents', 'suivante'],
    ['bases-vectorielles', 'knn', 'alternative'],
    ['rag-documents', 'bases-vectorielles', 'precedente'],
    ['rag-documents', 'evaluer-rag', 'suivante'],
    ['rag-documents', 'fine-tuning-lora-qlora', 'alternative'],
    ['evaluer-rag', 'rag-documents', 'precedente'],
    ['evaluer-rag', 'fine-tuning-lora-qlora', 'suivante'],
    ['fine-tuning-lora-qlora', 'evaluer-rag', 'precedente'],
    ['fine-tuning-lora-qlora', 'agents-llm-outils', 'suivante'],
    ['fine-tuning-lora-qlora', 'rag-documents', 'alternative'],
    ['fine-tuning-lora-qlora', 'nlp-bert-camembert', 'alternative'],
    ['agents-llm-outils', 'prompt-engineering', 'precedente'],
    ['agents-llm-outils', 'generation-images-diffusion', 'suivante'],
    ['generation-images-diffusion', 'fonctionnement-llm', 'precedente'],
    ['generation-images-diffusion', 'donnees-synthetiques', 'suivante'],
    ['donnees-synthetiques', 'generation-images-diffusion', 'precedente'],
    ['donnees-synthetiques', 'donnees-desequilibrees', 'alternative'],
];

return [
    'taxonomies' => [
        ['type' => 'outil', 'name' => 'Ollama', 'slug' => 'outil-ollama'],
        ['type' => 'outil', 'name' => 'llama.cpp', 'slug' => 'outil-llama-cpp'],
        ['type' => 'outil', 'name' => 'sentence-transformers', 'slug' => 'outil-sentence-transformers'],
        ['type' => 'outil', 'name' => 'FAISS', 'slug' => 'outil-faiss'],
        ['type' => 'outil', 'name' => 'PEFT', 'slug' => 'outil-peft'],
        ['type' => 'outil', 'name' => 'TRL', 'slug' => 'outil-trl'],
        ['type' => 'outil', 'name' => 'diffusers', 'slug' => 'outil-diffusers'],
        ['type' => 'outil', 'name' => 'SDV (Synthetic Data Vault)', 'slug' => 'outil-sdv'],
        ['type' => 'outil', 'name' => 'synthpop (R)', 'slug' => 'outil-synthpop'],
    ],
    'fiches' => $fiches,
    'links' => $liens,
];
