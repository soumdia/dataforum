<?php

// Lot 92 : web scraping (cadre légal, HTTP et HTML, API, pages statiques et dynamiques,
// Scrapy, robustesse, nettoyage), neuf fiches.
// Code non exécuté : requests, BeautifulSoup, Playwright, Scrapy, httr2, chromote, polite
// et robotstxt ne sont pas installés sur la machine de vérification, qui n'a pas accès au réseau.
// Sites utilisés : uniquement des sites prévus pour l'entraînement (books.toscrape.com,
// quotes.toscrape.com), des pages publiques de Wikipédia autorisées par robots.txt,
// un service de test (httpbin.org) et une API publique ouverte (data.gouv.fr).
// Ce lot déclare aussi les outils nouveaux du lot 93 (text mining) ; igraph est déclaré par le lot 86.

$partie = 'Partie 23 : Web scraping';

$fiches = [
    [
        'slug' => 'scraping-cadre-legal-robots',
        'title' => 'Ce qu’on a le droit de scraper : conditions d’utilisation, robots.txt, RGPD',
        'level' => 'debutant',
        'summary' => 'Avant toute collecte automatique, vérifier ce qui est permis : conditions d’utilisation du site, fichier robots.txt, données personnelles (RGPD) et rythme des requêtes.',
        'principle' => 'Le web scraping (moissonnage du web) consiste à faire lire des pages par un programme pour en extraire des données. Ce n’est pas interdit en soi, mais ce n’est pas permis partout : avant d’écrire la moindre ligne, lisez les conditions générales d’utilisation (CGU) du site, qui peuvent interdire la collecte automatique ou la réutilisation des contenus. Le fichier robots.txt, placé à la racine du site (https://site/robots.txt), indique ensuite quelles adresses les robots peuvent visiter et parfois le délai à respecter entre deux requêtes (Crawl-delay) ; il n’a pas valeur de contrat, mais l’ignorer est une faute de conduite et peut aggraver votre situation en cas de litige. Si les pages contiennent des données personnelles (noms, avis signés, profils), le RGPD s’applique : il faut une base légale, une finalité précise, la collecte du strict nécessaire et l’information des personnes ; en pratique, pour un exercice, n’en collectez pas. Enfin, un robot doit rester discret : un User-Agent honnête qui dit qui vous êtes, une pause d’une à plusieurs secondes entre les requêtes, et de préférence une API officielle quand elle existe. Le code de cette fiche lit le robots.txt de deux sites et vérifie, adresse par adresse, ce qui est autorisé.',
        'when_to_use' => [
            'Au tout début d’un projet de collecte, avant d’écrire le scraper, pour savoir si le site l’autorise et à quel rythme.',
            'Dans un scraper existant, à chaque nouvelle adresse visitée : la vérification avec robots.txt coûte une ligne de code.',
            'Pour documenter votre démarche dans un rapport ou un mémoire : sources, règles respectées, délai choisi, absence de données personnelles.',
        ],
        'when_to_avoid' => [
            'Ne croyez pas qu’un robots.txt absent ou permissif vaut autorisation : les CGU et le droit (bases de données, droit d’auteur, RGPD) s’appliquent toujours.',
            'Si le site propose une API ou un export (CSV, open data), utilisez-les plutôt que de scraper les pages : c’est plus fiable et clairement autorisé.',
            'Si la page est derrière une connexion (compte, abonnement) ou contient des données personnelles, ne la scrapez pas sans accord écrit du responsable du site.',
        ],
        'result_reading' => 'Pour chaque site, le programme affiche d’abord la pause retenue, puis une ligne par chemin avec le verdict « autorisé » ou « interdit ». Sur Wikipédia en français, vous devez vous attendre à voir l’article /wiki/Statistique autorisé, alors que les adresses qui commencent par /w/ (historique, modification) et les pages spéciales sont interdites aux robots : ce sont des pages coûteuses pour le serveur. Sur quotes.toscrape.com, si le site ne publie pas de robots.txt (réponse 404), toutes les adresses apparaissent autorisées : cela signifie seulement qu’aucune règle n’est écrite. En R, rt$permissions est un tableau à trois colonnes (field, useragent, value) qui liste les lignes Allow et Disallow, rt$check renvoie un vecteur de TRUE et FALSE dans l’ordre des chemins, et paths_allowed fait de même pour le second site. Si tout est interdit alors que le site est public, vérifiez que robots.txt n’a pas répondu 403 : le serveur refuse peut-être votre User-Agent.',
        'report_sentence' => null,
        'common_errors' => [
            'Croire que « public » veut dire « libre de droits » : une page visible sans compte peut être protégée par le droit d’auteur ou le droit des bases de données, et ses CGU peuvent interdire la collecte.',
            'Collecter des données personnelles (noms, pseudonymes, photos, avis signés) « pour voir » : le RGPD s’applique dès la collecte, même pour un projet d’étude.',
            'Lire robots.txt avec RobotFileParser.read() : la requête part avec le User-Agent par défaut de Python, que certains sites refusent (403), et tout devient alors interdit. Téléchargez le fichier avec votre propre User-Agent puis passez-le à parse().',
            'Se faire passer pour un navigateur grand public avec un faux User-Agent pour contourner un blocage : si le site vous bloque, c’est une réponse, pas un obstacle technique à contourner.',
            'Envoyer des dizaines de requêtes par seconde : vous pouvez ralentir ou faire tomber le site, et votre adresse sera bloquée. Respectez Crawl-delay, sinon une à plusieurs secondes de pause.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-web-scraping', 'domaine-ethique', 'objectif-collecter', 'etape-charger', 'outil-requests', 'outil-robotstxt'],
        'variants' => [
            [
                'slug' => 'python-robotparser',
                'language' => 'python',
                'libraries' => ['urllib.robotparser', 'requests'],
                'target_versions' => ['Python 3.12', 'requests 2.32'],
                'executed' => false,
                'code' => <<<'PY'
import time
from urllib import robotparser
from urllib.parse import urljoin

import requests

# User-Agent honnête : nom du programme et adresse de contact générique.
AGENT = "FicheScrapingPedagogique/1.0 (contact: scraping@exemple.org)"


def lire_robots(site):
    """Télécharge robots.txt avec notre User-Agent et renvoie un analyseur de règles."""
    regles = robotparser.RobotFileParser()
    reponse = requests.get(urljoin(site, "/robots.txt"), headers={"User-Agent": AGENT}, timeout=10)
    if reponse.status_code == 200:
        regles.parse(reponse.text.splitlines())
    elif reponse.status_code in (401, 403):
        regles.disallow_all = True        # accès refusé : on s'abstient de tout
    else:
        regles.parse([])                  # pas de fichier (404) : aucune règle écrite
    return regles


sites = {
    "https://quotes.toscrape.com": ["/", "/page/2/", "/login"],
    "https://fr.wikipedia.org": ["/wiki/Statistique", "/w/index.php?title=Statistique&action=history",
                                 "/wiki/Sp%C3%A9cial:Recherche"],
}
for site, chemins in sites.items():
    regles = lire_robots(site)
    delai = regles.crawl_delay(AGENT) or 2      # délai demandé par le site, sinon 2 secondes
    print(site, "| pause retenue :", delai, "s")
    for chemin in chemins:
        autorise = regles.can_fetch(AGENT, urljoin(site, chemin))
        print("   ", chemin, ":", "autorisé" if autorise else "interdit")
    time.sleep(delai)                           # lire robots.txt est déjà une requête
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'urllib.robotparser fait partie de Python et sait interpréter un fichier robots.txt. urljoin construit une adresse complète à partir du site et d’un chemin. requests sert à télécharger le fichier, time à faire une pause.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Un User-Agent honnête', 'explanation' => 'Le User-Agent est l’en-tête qui présente votre programme au serveur. Le vôtre doit dire ce qu’il est (un robot, son nom, sa version) et comment vous joindre. Mettez une adresse de contact générique de votre équipe, pas une adresse personnelle.', 'line_start' => 7, 'line_end' => 8],
                    ['title' => 'Télécharger et analyser robots.txt', 'explanation' => 'La fonction télécharge le fichier avec votre User-Agent, puis le confie à parse. Les trois cas suivent la convention habituelle : réponse 200, on applique les règles ; 401 ou 403, le site refuse l’accès, on considère tout comme interdit ; autre code (souvent 404), il n’y a pas de règle écrite.', 'line_start' => 11, 'line_end' => 21],
                    ['title' => 'Les adresses à tester', 'explanation' => 'Un dictionnaire associe chaque site à quelques chemins : des pages d’un site d’entraînement, puis un article de Wikipédia, une page d’historique (/w/) et une page spéciale, écrite sous sa forme encodée (%C3%A9 pour é), comme dans robots.txt.', 'line_start' => 24, 'line_end' => 28],
                    ['title' => 'Vérifier chaque adresse et respecter le délai', 'explanation' => 'crawl_delay renvoie le délai demandé pour votre robot, ou None ; « or 2 » prend alors 2 secondes. can_fetch répond True ou False pour une adresse complète. La pause en fin de boucle s’applique avant de passer au site suivant : dans un vrai scraper, on la place entre chaque requête vers un même site.', 'line_start' => 29, 'line_end' => 36],
                ],
                'parameters' => [
                    ['name' => 'User-Agent', 'role' => 'Identité déclarée de votre programme auprès du serveur.', 'effect_if_increased' => 'Un User-Agent précis (nom, version, contact) permet au site de vous joindre au lieu de vous bloquer.', 'starting_value' => '"MonProjet/1.0 (contact: equipe@exemple.org)"'],
                    ['name' => 'crawl_delay / délai par défaut', 'role' => 'Nombre de secondes d’attente entre deux requêtes vers le même site.', 'effect_if_increased' => 'Un délai plus long ralentit la collecte mais réduit la charge du serveur et le risque de blocage.', 'starting_value' => 'Celui du site, sinon 2 à 5 secondes'],
                    ['name' => 'timeout', 'role' => 'Temps maximal d’attente d’une réponse, en secondes.', 'effect_if_increased' => 'Une valeur plus grande tolère un serveur lent ; sans timeout, le programme peut attendre indéfiniment.', 'starting_value' => '10'],
                ],
            ],
            [
                'slug' => 'r-robotstxt',
                'language' => 'r',
                'libraries' => ['robotstxt'],
                'target_versions' => ['R 4.4', 'robotstxt 0.7'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(robotstxt))

# User-Agent honnête : nom du programme et adresse de contact générique.
agent <- "FicheScrapingPedagogique/1.0 (contact: scraping@exemple.org)"

# 1. Télécharger et analyser le robots.txt de Wikipédia en français.
rt <- robotstxt(domain = "fr.wikipedia.org", user_agent = agent)
print(head(rt$permissions, 8))
print(rt$crawl_delay)

# 2. Vérifier plusieurs chemins pour un robot quelconque ("*").
chemins <- c("/wiki/Statistique",
             "/w/index.php?title=Statistique&action=history",
             "/wiki/Sp%C3%A9cial:Recherche")
print(rt$check(paths = chemins, bot = "*"))

# 3. Délai à respecter : celui du site s'il existe, sinon 2 secondes.
delais <- as.numeric(rt$crawl_delay$value)
delai <- if (length(delais) > 0) max(delais) else 2
cat("Pause retenue :", delai, "secondes\n")
Sys.sleep(delai)

# 4. Raccourci : paths_allowed télécharge et vérifie en une seule fois.
print(paths_allowed(paths = c("/", "/page/2/", "/login"),
                    domain = "quotes.toscrape.com", bot = "*",
                    user_agent = agent))
RCODE,
                'explanations' => [
                    ['title' => 'Charger le package et se présenter', 'explanation' => 'robotstxt (rOpenSci) télécharge et interprète les fichiers robots.txt. L’agent est la chaîne envoyée au serveur pour identifier votre programme ; donnez une adresse de contact générique.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Lire les règles d’un site', 'explanation' => 'robotstxt télécharge https://fr.wikipedia.org/robots.txt et renvoie un objet. Son élément permissions liste chaque ligne Allow ou Disallow avec le robot concerné ; crawl_delay liste les délais demandés (tableau vide s’il n’y en a pas).', 'line_start' => 6, 'line_end' => 9],
                    ['title' => 'Tester des chemins', 'explanation' => 'La méthode check reçoit un vecteur de chemins et le nom du robot ; "*" désigne les règles qui s’appliquent à tous les robots. Elle renvoie TRUE (autorisé) ou FALSE (interdit) pour chaque chemin.', 'line_start' => 11, 'line_end' => 15],
                    ['title' => 'Choisir la pause', 'explanation' => 'Les valeurs de crawl_delay sont converties en nombres ; on garde la plus grande, ou 2 secondes s’il n’y en a aucune. Sys.sleep met R en pause : placez-la entre chaque requête vers un même site.', 'line_start' => 17, 'line_end' => 21],
                    ['title' => 'Vérifier en une ligne', 'explanation' => 'paths_allowed combine le téléchargement et la vérification pour un domaine. Il met le fichier en cache pendant la session R, ce qui évite de le redemander à chaque appel.', 'line_start' => 23, 'line_end' => 26],
                ],
                'parameters' => [
                    ['name' => 'bot', 'role' => 'Nom du robot dont on vérifie les règles.', 'effect_if_increased' => 'Avec le nom exact de votre robot, les règles qui lui sont propres s’appliquent en priorité sur celles de "*".', 'starting_value' => '"*"'],
                    ['name' => 'user_agent', 'role' => 'Identité envoyée lors du téléchargement de robots.txt.', 'effect_if_increased' => 'Un User-Agent explicite évite les refus de certains serveurs.', 'starting_value' => 'Nom du projet et contact générique'],
                    ['name' => 'delai', 'role' => 'Pause entre deux requêtes, en secondes.', 'effect_if_increased' => 'Plus long, la collecte est plus lente mais plus respectueuse du serveur.', 'starting_value' => 'Crawl-delay du site, sinon 2 à 5'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'scraping-http-html-selecteurs',
        'title' => 'Comprendre une page web : HTTP, GET et POST, HTML, sélecteurs CSS et XPath',
        'level' => 'debutant',
        'summary' => 'Les bases à connaître avant de scraper : comment un navigateur demande une page (HTTP, GET, POST, codes de statut) et comment repérer une information dans le HTML (sélecteurs CSS, XPath).',
        'principle' => 'Quand vous ouvrez une page, votre navigateur envoie une requête HTTP au serveur, qui renvoie une réponse : un code de statut (200 pour succès, 404 pour page introuvable, 403 pour accès refusé, 429 pour trop de requêtes, 500 pour erreur du serveur), des en-têtes (type de contenu, encodage, cookies) et un corps, le plus souvent du HTML. Une requête GET demande une ressource, avec d’éventuels paramètres dans l’adresse (?page=2) ; une requête POST envoie des données dans le corps de la requête, comme un formulaire. Le HTML est un arbre de balises imbriquées : chaque élément a un nom (div, p, a, table), des attributs (class, id, href) et un contenu. Pour désigner un élément, on utilise un sélecteur CSS (div.livre p.prix : les paragraphes de classe prix à l’intérieur d’un div de classe livre ; #l2 : l’élément d’identifiant l2) ou une expression XPath, qui décrit un chemin dans l’arbre comme un chemin de dossiers (//div[@class="livre"]/h3/a). Avant tout scraper, rappelez-vous les règles de la fiche précédente : CGU, robots.txt, pas de données personnelles, une pause entre les requêtes. Le meilleur outil pour trouver un sélecteur reste l’inspecteur de votre navigateur (clic droit, Inspecter).',
        'when_to_use' => [
            'Avant d’écrire votre premier scraper, pour comprendre ce que renvoie le serveur et lire un code d’erreur.',
            'Pour choisir un sélecteur précis et stable à partir de ce que montre l’inspecteur du navigateur.',
            'Pour comprendre pourquoi une donnée visible dans le navigateur est absente du HTML reçu (elle est alors ajoutée par JavaScript).',
        ],
        'when_to_avoid' => [
            'Si les données sont disponibles par une API ou en téléchargement : lisez directement le JSON ou le CSV, sans passer par le HTML.',
            'N’envoyez pas de requêtes POST à un formulaire réel (recherche, contact, connexion) pour vous entraîner : utilisez un service de test comme httpbin.org.',
            'Évitez les sélecteurs fragiles fondés sur la position (div:nth-child(7) > span) quand un identifiant ou une classe explicite existe.',
        ],
        'result_reading' => 'La première partie affiche le code 200 et le texte OK, puis le type de contenu (text/html, parfois suivi du jeu de caractères) et les premiers caractères de la page, qui commencent par une déclaration du type <!DOCTYPE html>. La requête POST vers httpbin.org renvoie en JSON ce que le service a reçu : vous devez retrouver le champ recherche avec la valeur statistique, ce qui prouve que les données sont parties dans le corps de la requête. Sur le petit document HTML, le sélecteur des prix renvoie deux textes (12,50 € et 4,90 €), celui des liens renvoie les deux titres complets lus dans l’attribut title (et non le texte tronqué « Le Petit... »), et le sélecteur #l2 .stock renvoie « Épuisé ». Les deux requêtes XPath donnent les mêmes titres puis l’identifiant l1, celui du seul livre en stock. Si un sélecteur renvoie une liste vide, la structure réelle diffère de celle que vous supposez : comparez avec l’inspecteur et avec le HTML reçu (pas celui affiché après JavaScript).',
        'report_sentence' => null,
        'common_errors' => [
            'Copier un sélecteur depuis l’inspecteur sans vérifier le HTML reçu par le programme : le navigateur montre la page après JavaScript, votre programme reçoit la page avant.',
            'Ignorer le code de statut : un 403 ou un 429 renvoie aussi du HTML (une page d’erreur), que le programme analyse sans rien trouver.',
            'Confondre le texte affiché et la valeur d’un attribut : le titre complet ou l’adresse d’un lien se lisent dans title ou href, pas dans le texte.',
            'Oublier qu’une classe CSS peut en contenir plusieurs (class="stock en-stock") : en XPath, @class="en-stock" échoue, contains(@class, "en-stock") fonctionne.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-web-scraping', 'objectif-collecter', 'etape-charger', 'outil-requests', 'outil-beautifulsoup', 'outil-httr2', 'outil-rvest'],
        'variants' => [
            [
                'slug' => 'python-requests-beautifulsoup',
                'language' => 'python',
                'libraries' => ['requests', 'beautifulsoup4', 'lxml'],
                'target_versions' => ['Python 3.12', 'requests 2.32', 'beautifulsoup4 4.12', 'lxml 5.3'],
                'executed' => false,
                'code' => <<<'PY'
import requests
from bs4 import BeautifulSoup
from lxml import html

AGENT = {"User-Agent": "FicheScrapingPedagogique/1.0 (contact: scraping@exemple.org)"}

# 1. Requête GET : le programme demande une page, le serveur répond.
reponse = requests.get("https://books.toscrape.com/", headers=AGENT, timeout=10)
print(reponse.status_code, reponse.reason)
print(reponse.headers.get("Content-Type"))
print(reponse.text[:60])

# 2. Requête POST : on envoie des données (ici à un service de test public).
envoi = requests.post("https://httpbin.org/post", data={"recherche": "statistique"},
                      headers=AGENT, timeout=10)
print(envoi.json()["form"])

# 3. Le HTML est un arbre de balises imbriquées les unes dans les autres.
page = """
<div class="livre" id="l1"><h3><a href="a.html" title="Le Petit Prince">Le Petit...</a></h3>
  <p class="prix">12,50 €</p><p class="stock en-stock">En stock</p></div>
<div class="livre" id="l2"><h3><a href="b.html" title="Candide">Candide</a></h3>
  <p class="prix">4,90 €</p><p class="stock">Épuisé</p></div>
"""

# 4. Sélecteurs CSS : balise, .classe, #identifiant, parent > enfant direct.
soupe = BeautifulSoup(page, "html.parser")
print([p.get_text() for p in soupe.select("div.livre p.prix")])
print([a["title"] for a in soupe.select("h3 > a")])
print(soupe.select_one("#l2 .stock").get_text())

# 5. XPath : le même arbre décrit comme un chemin de dossiers.
arbre = html.fromstring(page)
print(arbre.xpath("//div[@class='livre']/h3/a/@title"))
print(arbre.xpath("//p[contains(@class, 'en-stock')]/../@id"))
PY,
                'explanations' => [
                    ['title' => 'Importer et se présenter', 'explanation' => 'requests envoie les requêtes HTTP, BeautifulSoup lit le HTML avec des sélecteurs CSS, lxml permet les requêtes XPath. Le dictionnaire AGENT contient l’en-tête User-Agent envoyé à chaque requête.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Une requête GET', 'explanation' => 'requests.get demande la page d’accueil d’un site d’entraînement. status_code et reason donnent le code de statut et son libellé ; headers contient les en-têtes de la réponse ; text est le corps décodé en texte, dont on affiche les 60 premiers caractères.', 'line_start' => 7, 'line_end' => 11],
                    ['title' => 'Une requête POST', 'explanation' => 'requests.post envoie le dictionnaire data comme un formulaire. httpbin.org est un service public conçu pour tester les requêtes : il renvoie en JSON ce qu’il a reçu, que json() transforme en dictionnaire Python. On y lit le champ form.', 'line_start' => 13, 'line_end' => 16],
                    ['title' => 'Un petit document HTML', 'explanation' => 'Pour s’exercer sans réseau, on écrit deux fiches de livre dans une chaîne. Chaque livre est un div de classe livre avec un identifiant, un titre dans un lien, un prix et un état de stock. Le premier paragraphe de stock porte deux classes.', 'line_start' => 18, 'line_end' => 24],
                    ['title' => 'Sélecteurs CSS', 'explanation' => 'select renvoie la liste de tous les éléments qui correspondent, select_one le premier. "div.livre p.prix" cherche les p de classe prix n’importe où sous un div de classe livre ; "h3 > a" les liens enfants directs d’un h3 ; "#l2 .stock" l’élément de classe stock sous l’élément d’identifiant l2. get_text lit le texte, a["title"] lit un attribut.', 'line_start' => 26, 'line_end' => 30],
                    ['title' => 'Requêtes XPath', 'explanation' => 'html.fromstring construit l’arbre. // signifie « n’importe où en dessous », [@class=’livre’] filtre sur un attribut, /@title lit un attribut. contains(@class, ’en-stock’) accepte les éléments qui ont plusieurs classes ; /.. remonte au parent, dont on lit l’identifiant.', 'line_start' => 32, 'line_end' => 35],
                ],
                'parameters' => [
                    ['name' => 'headers', 'role' => 'En-têtes HTTP envoyés avec la requête, dont le User-Agent.', 'effect_if_increased' => 'Ajouter Accept-Language: fr demande la version française d’un site multilingue.', 'starting_value' => '{"User-Agent": "..."}'],
                    ['name' => 'data (POST)', 'role' => 'Données envoyées dans le corps de la requête, comme un formulaire.', 'effect_if_increased' => 'json= à la place de data= envoie un corps JSON, attendu par beaucoup d’API.', 'starting_value' => 'Un petit dictionnaire'],
                    ['name' => 'timeout', 'role' => 'Durée maximale d’attente de la réponse, en secondes.', 'effect_if_increased' => 'Plus long, il tolère un serveur lent ; trop court, il coupe des requêtes valides.', 'starting_value' => '10'],
                    ['name' => '"html.parser"', 'role' => 'Analyseur HTML utilisé par BeautifulSoup.', 'effect_if_increased' => '"lxml" est plus rapide sur de grosses pages ; "html5lib" est le plus tolérant avec du HTML mal formé.', 'starting_value' => '"html.parser" (inclus dans Python)'],
                ],
            ],
            [
                'slug' => 'r-httr2-rvest',
                'language' => 'r',
                'libraries' => ['httr2', 'rvest'],
                'target_versions' => ['R 4.4', 'httr2 1.0', 'rvest 1.0.4'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(httr2)
  library(rvest)
})
agent <- "FicheScrapingPedagogique/1.0 (contact: scraping@exemple.org)"

# 1. Requête GET et lecture de la réponse.
rep <- request("https://books.toscrape.com/") |>
  req_user_agent(agent) |>
  req_perform()
print(resp_status(rep))
print(resp_content_type(rep))
print(substr(resp_body_string(rep), 1, 60))

# 2. Requête POST : un formulaire envoyé à un service de test public.
envoi <- request("https://httpbin.org/post") |>
  req_user_agent(agent) |>
  req_body_form(recherche = "statistique") |>
  req_perform()
print(resp_body_json(envoi)$form)

# 3. Un petit document HTML, lu comme un arbre.
page <- read_html('
<div class="livre" id="l1"><h3><a href="a.html" title="Le Petit Prince">Le Petit...</a></h3>
  <p class="prix">12,50 €</p><p class="stock en-stock">En stock</p></div>
<div class="livre" id="l2"><h3><a href="b.html" title="Candide">Candide</a></h3>
  <p class="prix">4,90 €</p><p class="stock">Épuisé</p></div>')

# 4. Sélecteurs CSS, puis XPath.
print(html_text2(html_elements(page, "div.livre p.prix")))
print(html_attr(html_elements(page, "h3 > a"), "title"))
print(html_text2(html_element(page, "#l2 .stock")))
print(html_attr(html_elements(page, xpath = "//div[@class='livre']/h3/a"), "title"))
print(html_attr(html_elements(page, xpath = "//p[contains(@class, 'en-stock')]/.."), "id"))
RCODE,
                'explanations' => [
                    ['title' => 'Charger les packages', 'explanation' => 'httr2 construit et envoie les requêtes HTTP, rvest lit le HTML. agent contient le User-Agent envoyé au serveur.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Une requête GET', 'explanation' => 'request crée la requête, req_user_agent ajoute l’en-tête, req_perform l’envoie (et lève une erreur si le statut est 400 ou plus). resp_status donne le code, resp_content_type le type de contenu, resp_body_string le corps en texte.', 'line_start' => 7, 'line_end' => 13],
                    ['title' => 'Une requête POST', 'explanation' => 'req_body_form transforme la requête en POST avec un corps de formulaire. httpbin.org renvoie ce qu’il a reçu en JSON ; resp_body_json le convertit en liste R, dont on affiche l’élément form.', 'line_start' => 15, 'line_end' => 20],
                    ['title' => 'Un petit document HTML', 'explanation' => 'read_html accepte une adresse, un fichier ou, comme ici, une chaîne qui contient du HTML. La chaîne est entourée d’apostrophes pour pouvoir contenir des guillemets doubles.', 'line_start' => 22, 'line_end' => 27],
                    ['title' => 'Sélecteurs CSS et XPath', 'explanation' => 'html_elements renvoie tous les éléments qui correspondent, html_element un seul. html_text2 lit le texte comme il s’afficherait, html_attr lit un attribut. L’argument xpath remplace le sélecteur CSS ; /.. remonte au parent du paragraphe en stock.', 'line_start' => 29, 'line_end' => 34],
                ],
                'parameters' => [
                    ['name' => 'req_user_agent', 'role' => 'Fixe l’en-tête User-Agent de la requête.', 'effect_if_increased' => 'Sans lui, httr2 envoie son propre nom et sa version, ce qui reste acceptable mais moins informatif.', 'starting_value' => 'Nom du projet et contact générique'],
                    ['name' => 'req_body_form', 'role' => 'Corps de formulaire d’une requête POST.', 'effect_if_increased' => 'req_body_json envoie un corps JSON, attendu par beaucoup d’API.', 'starting_value' => 'Un ou deux champs'],
                    ['name' => 'css / xpath', 'role' => 'Façon de désigner les éléments dans html_elements.', 'effect_if_increased' => 'XPath permet de remonter au parent ou de filtrer sur le texte, ce que CSS ne sait pas faire.', 'starting_value' => 'CSS par défaut, XPath si besoin'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'scraping-api-json-pagination',
        'title' => 'Utiliser une API plutôt que scraper : clés, pagination, JSON',
        'level' => 'debutant',
        'summary' => 'Interroger une API publique (data.gouv.fr) au lieu de scraper des pages : paramètres de requête, réponse JSON, pagination, clé d’API gardée hors du code.',
        'principle' => 'Une API (interface de programmation) est une porte d’entrée prévue pour les programmes : au lieu de renvoyer une page HTML pensée pour l’œil humain, elle renvoie des données structurées, le plus souvent en JSON (JavaScript Object Notation), un format de dictionnaires et de listes imbriqués. Quand un site propose une API, c’est presque toujours la meilleure option : l’usage est explicitement autorisé (lisez quand même ses conditions et ses limites de débit), les données sont propres et la structure change rarement. Beaucoup d’API demandent une clé, un identifiant secret transmis dans un en-tête ou un paramètre ; elle ne s’écrit jamais dans le code ni dans un dépôt Git, on la lit dans une variable d’environnement. Les résultats sont découpés en pages : on demande la page 1, puis la 2, et ainsi de suite tant que la réponse indique une page suivante. L’exemple interroge l’API ouverte de data.gouv.fr, qui ne demande pas de clé pour lire les jeux de données publics.',
        'when_to_use' => [
            'Dès qu’une API officielle donne accès aux données qui vous intéressent : open data, météo, statistiques publiques, encyclopédies.',
            'Quand vous devez mettre à jour régulièrement une collecte : une API change moins souvent qu’une mise en page.',
            'Quand vous avez besoin de beaucoup de résultats : la pagination de l’API est prévue pour cela, dans des limites annoncées.',
        ],
        'when_to_avoid' => [
            'Si l’API impose des conditions incompatibles avec votre usage (usage commercial interdit, quotas trop faibles) : contactez le fournisseur plutôt que de scraper les pages en contournement.',
            'Si un simple fichier à télécharger (CSV, Parquet) contient déjà tout : un seul téléchargement vaut mieux que des centaines d’appels.',
            'Ne partagez jamais un script qui contient une clé d’API en clair : la clé doit être révoquée dès qu’elle a fuité.',
        ],
        'result_reading' => 'Le programme affiche d’abord le nombre total de jeux de données trouvés par la recherche (un entier, de quelques dizaines à quelques centaines selon le moment). Le tableau final a au plus 60 lignes (3 pages de 20) et 4 colonnes : titre, producteur, date de mise à jour et adresse de la page du jeu. Les premières lignes, triées de la plus récente à la plus ancienne mise à jour, montrent des titres liés à la qualité de l’air et des producteurs comme des associations agréées de surveillance ou des collectivités. Une colonne producteur vide signifie que le jeu n’est pas publié par une organisation. Si vous obtenez une erreur 429, vous interrogez l’API trop vite ; une erreur 401 ou 403 signale une clé manquante ou invalide pour un point d’accès protégé. Si le total est 0, vérifiez l’orthographe de la recherche.',
        'report_sentence' => null,
        'common_errors' => [
            'Écrire la clé d’API dans le script puis le publier sur GitHub : des robots parcourent les dépôts publics à la recherche de clés en quelques minutes.',
            'Oublier la pagination et croire que la première réponse contient tout : la plupart des API renvoient 20 à 100 résultats par page.',
            'Boucler sans condition d’arrêt sur next_page : prévoyez un nombre maximal de pages, surtout pendant les essais.',
            'Ignorer les limites de débit annoncées (par exemple quelques requêtes par seconde) : l’API répond 429 puis peut bloquer votre adresse.',
            'Aplatir le JSON à la main sans tenir compte des champs absents : utilisez get() en Python ou %||% en R pour ne pas planter sur une valeur nulle.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-web-scraping', 'objectif-collecter', 'etape-charger', 'outil-requests', 'outil-pandas', 'outil-httr2'],
        'variants' => [
            [
                'slug' => 'python-requests',
                'language' => 'python',
                'libraries' => ['requests', 'pandas'],
                'target_versions' => ['Python 3.12', 'requests 2.32', 'pandas 2.2'],
                'executed' => false,
                'code' => <<<'PY'
import os
import time

import pandas as pd
import requests

URL = "https://www.data.gouv.fr/api/1/datasets/"
session = requests.Session()
session.headers["User-Agent"] = "FicheScrapingPedagogique/1.0 (contact: scraping@exemple.org)"

# Une clé d'API ne s'écrit jamais dans le code : on la lit dans l'environnement.
cle = os.environ.get("CLE_API_DATAGOUV")       # inutile pour lire, exigée pour publier
if cle:
    session.headers["X-API-KEY"] = cle

lignes = []
for page in range(1, 4):                        # 3 pages au plus pour l'exemple
    parametres = {"q": "qualité de l'air", "page": page, "page_size": 20}
    reponse = session.get(URL, params=parametres, timeout=10)
    reponse.raise_for_status()
    contenu = reponse.json()                    # le JSON devient un dictionnaire Python
    if page == 1:
        print("Jeux de données trouvés :", contenu["total"])
    for jeu in contenu["data"]:
        lignes.append({
            "titre": jeu["title"],
            "producteur": (jeu.get("organization") or {}).get("name"),
            "mise_a_jour": jeu.get("last_update"),
            "adresse": jeu.get("page"),
        })
    if not contenu.get("next_page"):            # plus de page suivante : on s'arrête
        break
    time.sleep(1)                               # politesse, même avec une API

jeux = pd.DataFrame(lignes)
jeux["mise_a_jour"] = pd.to_datetime(jeux["mise_a_jour"], errors="coerce", utc=True)
print(jeux.shape)
print(jeux.sort_values("mise_a_jour", ascending=False).head())
jeux.to_csv("jeux_qualite_air.csv", index=False)
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'os lit les variables d’environnement, time fait les pauses, requests interroge l’API et pandas range les résultats dans un tableau.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Une session avec un User-Agent', 'explanation' => 'Une Session garde les mêmes en-têtes pour toutes les requêtes et réutilise la connexion, ce qui est plus rapide et plus poli pour le serveur.', 'line_start' => 7, 'line_end' => 9],
                    ['title' => 'La clé d’API hors du code', 'explanation' => 'os.environ.get renvoie la valeur de la variable d’environnement, ou None si elle n’existe pas. La clé n’est ajoutée à l’en-tête que si elle est définie. data.gouv.fr ne l’exige pas pour lire, mais beaucoup d’autres API si.', 'line_start' => 11, 'line_end' => 14],
                    ['title' => 'Demander une page de résultats', 'explanation' => 'params ajoute à l’adresse la recherche (q), le numéro de page et le nombre de résultats par page ; requests se charge de l’encodage des accents et des espaces. raise_for_status lève une erreur si le statut indique un échec. json() convertit la réponse, et total donne le nombre de résultats.', 'line_start' => 16, 'line_end' => 23],
                    ['title' => 'Aplatir le JSON', 'explanation' => 'contenu["data"] est la liste des jeux de la page. Pour chacun, on garde quatre champs. get renvoie None si un champ manque ; « or {} » évite une erreur quand organization vaut null (jeu publié sans organisation).', 'line_start' => 24, 'line_end' => 30],
                    ['title' => 'Passer à la page suivante', 'explanation' => 'L’API indique dans next_page l’adresse de la page suivante, ou null à la dernière page : on arrête alors la boucle. Une pause d’une seconde sépare deux appels.', 'line_start' => 31, 'line_end' => 33],
                    ['title' => 'Ranger et enregistrer', 'explanation' => 'Le tableau pandas est construit à partir de la liste de dictionnaires. to_datetime convertit les dates au format ISO (errors="coerce" met NaT si une date est illisible). On trie par date, on affiche les premières lignes et on enregistre un CSV pour ne pas réinterroger l’API.', 'line_start' => 35, 'line_end' => 39],
                ],
                'parameters' => [
                    ['name' => 'page_size', 'role' => 'Nombre de résultats renvoyés par page.', 'effect_if_increased' => 'Une valeur plus grande réduit le nombre d’appels, dans la limite fixée par l’API.', 'starting_value' => '20 à 100'],
                    ['name' => 'range(1, 4)', 'role' => 'Nombre maximal de pages demandées.', 'effect_if_increased' => 'Plus de pages donne plus de résultats ; gardez une limite pendant les essais.', 'starting_value' => '3 pages pour tester, puis la totalité'],
                    ['name' => 'X-API-KEY', 'role' => 'En-tête qui transmet la clé d’API (le nom de l’en-tête dépend de l’API).', 'effect_if_increased' => 'Sans clé valide, les points d’accès protégés répondent 401 ou 403.', 'starting_value' => 'Lu dans une variable d’environnement'],
                    ['name' => 'time.sleep', 'role' => 'Pause entre deux appels.', 'effect_if_increased' => 'Plus longue, elle éloigne le risque de dépasser la limite de débit.', 'starting_value' => '1 seconde'],
                ],
            ],
            [
                'slug' => 'r-httr2',
                'language' => 'r',
                'libraries' => ['httr2'],
                'target_versions' => ['R 4.4', 'httr2 1.0'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(httr2))

base <- request("https://www.data.gouv.fr/api/1/datasets/") |>
  req_user_agent("FicheScrapingPedagogique/1.0 (contact: scraping@exemple.org)") |>
  req_timeout(10)

# Une clé d'API se lit dans l'environnement (fichier .Renviron), jamais en clair.
cle <- Sys.getenv("CLE_API_DATAGOUV")
if (nzchar(cle)) base <- req_headers(base, `X-API-KEY` = cle)

morceaux <- list()
for (page in 1:3) {
  contenu <- base |>
    req_url_query(q = "qualité de l'air", page = page, page_size = 20) |>
    req_perform() |>
    resp_body_json()
  if (page == 1) cat("Jeux de données trouvés :", contenu$total, "\n")
  morceaux[[page]] <- do.call(rbind, lapply(contenu$data, function(jeu) data.frame(
    titre = jeu$title,
    producteur = jeu$organization$name %||% NA,
    mise_a_jour = jeu$last_update %||% NA,
    adresse = jeu$page %||% NA
  )))
  if (is.null(contenu$next_page)) break
  Sys.sleep(1)
}
jeux <- do.call(rbind, morceaux)
jeux$mise_a_jour <- as.POSIXct(substr(jeux$mise_a_jour, 1, 19), format = "%Y-%m-%dT%H:%M:%S", tz = "UTC")
print(dim(jeux))
print(head(jeux[order(jeux$mise_a_jour, decreasing = TRUE), ]))
write.csv(jeux, "jeux_qualite_air.csv", row.names = FALSE)
RCODE,
                'explanations' => [
                    ['title' => 'Préparer la requête de base', 'explanation' => 'request crée une requête vers le point d’accès des jeux de données ; req_user_agent et req_timeout s’appliquent à tous les appels construits à partir de base.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'La clé d’API hors du code', 'explanation' => 'Sys.getenv lit une variable définie dans le fichier .Renviron (ou renvoie une chaîne vide). nzchar teste si la chaîne est non vide ; seulement dans ce cas, req_headers ajoute la clé. Les accents graves entourent un nom qui contient des tirets.', 'line_start' => 7, 'line_end' => 9],
                    ['title' => 'Demander une page', 'explanation' => 'req_url_query ajoute les paramètres à l’adresse, req_perform envoie la requête (erreur si le statut est 400 ou plus) et resp_body_json convertit la réponse en listes R imbriquées. Le total s’affiche à la première page.', 'line_start' => 11, 'line_end' => 17],
                    ['title' => 'Aplatir le JSON', 'explanation' => 'lapply parcourt les jeux de la page et crée un petit data.frame par jeu ; do.call(rbind, …) les empile. L’opérateur %||% (R 4.4 et plus) remplace une valeur NULL par NA, ce qui évite une erreur quand un champ manque.', 'line_start' => 18, 'line_end' => 23],
                    ['title' => 'Pagination et pause', 'explanation' => 'next_page vaut null (NULL en R) à la dernière page : la boucle s’arrête. Sinon, une pause d’une seconde précède l’appel suivant.', 'line_start' => 24, 'line_end' => 26],
                    ['title' => 'Assembler et enregistrer', 'explanation' => 'Les pages sont empilées, la date ISO est convertie en date-heure (on garde les 19 premiers caractères, sans fuseau ni fractions de seconde), le tableau est trié et enregistré en CSV.', 'line_start' => 27, 'line_end' => 31],
                ],
                'parameters' => [
                    ['name' => 'page_size', 'role' => 'Nombre de résultats par page.', 'effect_if_increased' => 'Moins d’appels pour le même nombre de résultats, dans la limite de l’API.', 'starting_value' => '20 à 100'],
                    ['name' => 'req_timeout', 'role' => 'Durée maximale d’attente d’une réponse, en secondes.', 'effect_if_increased' => 'Plus long, il tolère une API lente.', 'starting_value' => '10'],
                    ['name' => 'Sys.sleep', 'role' => 'Pause entre deux appels.', 'effect_if_increased' => 'Plus longue, elle protège des limites de débit.', 'starting_value' => '1 seconde'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'scraping-page-statique',
        'title' => 'Scraper une page statique : requests et BeautifulSoup, rvest',
        'level' => 'debutant',
        'summary' => 'Extraire les livres d’un catalogue d’entraînement (books.toscrape.com) : télécharger chaque page, repérer les blocs, lire titre, prix, stock et note, puis enregistrer un tableau.',
        'principle' => 'Une page statique est envoyée par le serveur avec tout son contenu déjà écrit dans le HTML : ce que vous voyez est ce que votre programme reçoit. Le scraping suit alors toujours les mêmes étapes. On télécharge la page, on l’analyse pour obtenir un arbre, on repère le bloc qui se répète (une fiche de livre, une ligne de résultat), puis on lit dans chaque bloc les champs utiles avec des sélecteurs relatifs à ce bloc. On répète l’opération sur les pages suivantes, avec une pause entre deux requêtes, et on range le tout dans un tableau que l’on enregistre tout de suite, pour ne pas avoir à retélécharger. L’exemple utilise books.toscrape.com, un site créé exprès pour s’entraîner au scraping : ses données sont fictives et sa collecte est permise. Sur un vrai site, les règles de la première fiche (CGU, robots.txt, absence de données personnelles, pause) passent avant tout.',
        'when_to_use' => [
            'Quand l’information est visible dans le code source de la page (Ctrl+U dans le navigateur) et qu’aucune API ne la fournit.',
            'Pour collecter un nombre raisonnable de pages qui partagent la même structure (catalogue, liste de résultats, archives).',
            'Pour constituer un jeu de données d’entraînement à partir d’un site prévu pour cela.',
        ],
        'when_to_avoid' => [
            'Si le contenu n’apparaît pas dans le code source mais seulement après chargement : il est ajouté par JavaScript, voyez la fiche sur les pages dynamiques.',
            'Pour des milliers de pages ou un suivi régulier : un framework comme Scrapy gère mieux la file d’attente, les reprises et le rythme.',
            'Si les CGU interdisent la collecte ou si les pages contiennent des données personnelles.',
        ],
        'result_reading' => 'Chaque page du catalogue contient 20 livres : avec 3 pages, le tableau doit avoir 60 lignes et 5 colonnes. Les premières lignes montrent des titres en anglais (le site est en anglais), un prix sous forme de texte avec le symbole livre sterling (par exemple £51.77), la mention In stock, une note de 1 à 5 et une adresse complète vers la fiche du livre. Le prix reste du texte à ce stade : sa conversion en nombre fait l’objet de la fiche sur le nettoyage. Si les prix s’affichent avec un caractère parasite (Â£), le texte a été décodé avec le mauvais encodage. Si le tableau est vide, le sélecteur du bloc (article.product_pod) ne correspond plus à la page : ouvrez l’inspecteur pour vérifier.',
        'report_sentence' => null,
        'common_errors' => [
            'Chercher les champs dans toute la page au lieu de chaque bloc : les listes de titres et de prix se décalent dès qu’un champ manque dans un bloc.',
            'Garder les adresses relatives (../page.html) : convertissez-les en adresses complètes avec urljoin ou url_absolute, sinon elles sont inutilisables plus tard.',
            'Passer reponse.text à BeautifulSoup quand le serveur n’annonce pas l’encodage : requests suppose alors ISO-8859-1 et les caractères spéciaux sont abîmés. Passez reponse.content (les octets), BeautifulSoup lit l’encodage dans la page.',
            'Supprimer la pause entre les pages pour aller plus vite : c’est la première cause de blocage, et un manque de respect envers le site.',
            'Ne rien enregistrer avant la fin : si la page 40 plante, tout est perdu. Écrivez les résultats au fur et à mesure ou page par page.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-web-scraping', 'objectif-collecter', 'etape-charger', 'outil-requests', 'outil-beautifulsoup', 'outil-pandas', 'outil-rvest', 'outil-httr2'],
        'variants' => [
            [
                'slug' => 'python-beautifulsoup',
                'language' => 'python',
                'libraries' => ['requests', 'beautifulsoup4', 'pandas'],
                'target_versions' => ['Python 3.12', 'requests 2.32', 'beautifulsoup4 4.12', 'pandas 2.2'],
                'executed' => false,
                'code' => <<<'PY'
import time
from urllib.parse import urljoin

import pandas as pd
import requests
from bs4 import BeautifulSoup

AGENT = {"User-Agent": "FicheScrapingPedagogique/1.0 (contact: scraping@exemple.org)"}
NOTES = {"One": 1, "Two": 2, "Three": 3, "Four": 4, "Five": 5}

livres = []
for numero in range(1, 4):                       # 3 pages sur 50, pour l'exemple
    url = f"https://books.toscrape.com/catalogue/page-{numero}.html"
    reponse = requests.get(url, headers=AGENT, timeout=10)
    reponse.raise_for_status()
    soupe = BeautifulSoup(reponse.content, "html.parser")   # octets : bs4 lit l'encodage
    for bloc in soupe.select("article.product_pod"):
        lien = bloc.select_one("h3 a")
        classes = bloc.select_one("p.star-rating")["class"]  # ex. ["star-rating", "Three"]
        livres.append({
            "titre": lien["title"],
            "prix": bloc.select_one("p.price_color").get_text(strip=True),
            "disponible": bloc.select_one("p.availability").get_text(strip=True),
            "note": NOTES.get(classes[-1]),
            "url": urljoin(url, lien["href"]),
        })
    time.sleep(2)                                # pause entre deux pages

livres = pd.DataFrame(livres)
print(livres.shape)
print(livres.head())
livres.to_csv("livres_bruts.csv", index=False)
PY,
                'explanations' => [
                    ['title' => 'Importer et préparer', 'explanation' => 'urljoin complète les adresses relatives. AGENT contient le User-Agent. Le site code la note dans une classe CSS en anglais (Three) : le dictionnaire NOTES la traduit en nombre.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Télécharger et analyser chaque page', 'explanation' => 'Les pages du catalogue suivent le modèle page-1.html, page-2.html… : une f-string construit l’adresse. raise_for_status arrête le programme si la page renvoie une erreur. BeautifulSoup reçoit les octets (content) et lit lui-même l’encodage déclaré dans la page.', 'line_start' => 11, 'line_end' => 16],
                    ['title' => 'Parcourir les blocs', 'explanation' => 'Chaque livre est un élément article de classe product_pod. Pour chacun, on cherche le lien du titre et la liste des classes du paragraphe de note ; la dernière classe donne la note en toutes lettres.', 'line_start' => 17, 'line_end' => 19],
                    ['title' => 'Lire les champs et faire une pause', 'explanation' => 'Le titre complet est dans l’attribut title du lien (le texte affiché est tronqué). get_text(strip=True) lit le texte sans espaces autour. urljoin transforme l’adresse relative du livre en adresse complète. Après chaque page, une pause de 2 secondes.', 'line_start' => 20, 'line_end' => 27],
                    ['title' => 'Ranger et enregistrer', 'explanation' => 'La liste de dictionnaires devient un DataFrame : une ligne par livre, une colonne par champ. shape donne ses dimensions. Le CSV brut est enregistré tel quel ; le nettoyage (prix en nombre, stock) vient ensuite.', 'line_start' => 29, 'line_end' => 32],
                ],
                'parameters' => [
                    ['name' => 'range(1, 4)', 'role' => 'Pages du catalogue à parcourir.', 'effect_if_increased' => 'range(1, 51) parcourt les 50 pages, soit 1 000 livres et environ 2 minutes avec la pause.', 'starting_value' => '3 pages pour tester'],
                    ['name' => 'time.sleep(2)', 'role' => 'Pause entre deux pages.', 'effect_if_increased' => 'Plus longue, la collecte est plus lente mais plus discrète.', 'starting_value' => '1 à 5 secondes'],
                    ['name' => '"article.product_pod"', 'role' => 'Sélecteur du bloc qui se répète.', 'effect_if_increased' => 'Un sélecteur trop large ramasse d’autres éléments ; trop précis, il casse au moindre changement du site.', 'starting_value' => 'Balise et classe du bloc'],
                ],
            ],
            [
                'slug' => 'r-rvest',
                'language' => 'r',
                'libraries' => ['httr2', 'rvest'],
                'target_versions' => ['R 4.4', 'httr2 1.0', 'rvest 1.0.4'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(httr2)
  library(rvest)
})
agent <- "FicheScrapingPedagogique/1.0 (contact: scraping@exemple.org)"
notes <- c(One = 1, Two = 2, Three = 3, Four = 4, Five = 5)

lire_page <- function(numero) {
  url <- sprintf("https://books.toscrape.com/catalogue/page-%d.html", numero)
  page <- request(url) |> req_user_agent(agent) |> req_perform() |> resp_body_html()
  blocs <- html_elements(page, "article.product_pod")
  liens <- html_element(blocs, "h3 a")
  classes <- html_attr(html_element(blocs, "p.star-rating"), "class")
  data.frame(
    titre = html_attr(liens, "title"),
    prix = html_text2(html_element(blocs, "p.price_color")),
    disponible = trimws(html_text2(html_element(blocs, "p.availability"))),
    note = unname(notes[sub("star-rating ", "", classes)]),
    url = url_absolute(html_attr(liens, "href"), url)
  )
}

morceaux <- list()
for (numero in 1:3) {                 # 3 pages sur 50, pour l'exemple
  morceaux[[numero]] <- lire_page(numero)
  Sys.sleep(2)                        # pause entre deux pages
}
livres <- do.call(rbind, morceaux)
print(dim(livres))
print(head(livres))
write.csv(livres, "livres_bruts.csv", row.names = FALSE)
RCODE,
                'explanations' => [
                    ['title' => 'Charger et préparer', 'explanation' => 'httr2 télécharge avec un User-Agent choisi, rvest analyse le HTML. Le vecteur nommé notes traduit la note écrite en anglais dans une classe CSS.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Télécharger une page', 'explanation' => 'sprintf construit l’adresse de la page numéro n. La requête est envoyée avec req_perform ; resp_body_html transforme la réponse en document HTML que rvest sait interroger.', 'line_start' => 8, 'line_end' => 10],
                    ['title' => 'Repérer les blocs', 'explanation' => 'html_elements renvoie les 20 blocs de la page. html_element (au singulier), appliqué aux blocs, renvoie exactement un élément par bloc, ou NA s’il manque : les colonnes restent alignées.', 'line_start' => 11, 'line_end' => 13],
                    ['title' => 'Construire le tableau de la page', 'explanation' => 'Chaque colonne est lue dans les blocs : attribut title du lien, texte du prix, texte du stock sans espaces autour (trimws), note obtenue en retirant « star-rating » de la classe, et adresse complète avec url_absolute.', 'line_start' => 14, 'line_end' => 21],
                    ['title' => 'Parcourir les pages avec une pause', 'explanation' => 'La boucle appelle la fonction pour chaque page et range les tableaux dans une liste ; Sys.sleep(2) attend deux secondes entre deux pages.', 'line_start' => 23, 'line_end' => 27],
                    ['title' => 'Assembler et enregistrer', 'explanation' => 'do.call(rbind, …) empile les tableaux des pages. On affiche les dimensions et les premières lignes, puis on enregistre le CSV brut.', 'line_start' => 28, 'line_end' => 31],
                ],
                'parameters' => [
                    ['name' => '1:3', 'role' => 'Pages à parcourir.', 'effect_if_increased' => '1:50 parcourt tout le catalogue.', 'starting_value' => '1:3 pour tester'],
                    ['name' => 'Sys.sleep(2)', 'role' => 'Pause entre deux pages.', 'effect_if_increased' => 'Plus longue, la collecte est plus discrète.', 'starting_value' => '1 à 5 secondes'],
                    ['name' => 'html_element / html_elements', 'role' => 'Un élément par bloc, ou tous les éléments.', 'effect_if_increased' => 'html_elements sur les blocs peut renvoyer plus ou moins d’éléments que de blocs et décaler les colonnes.', 'starting_value' => 'html_element à l’intérieur d’un bloc'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'scraping-tableaux-html',
        'title' => 'Extraire des tableaux HTML vers un DataFrame : read_html, html_table',
        'level' => 'debutant',
        'summary' => 'Transformer directement les balises table d’une page en tableau de données avec pandas.read_html ou rvest::html_table, puis corriger en-têtes et nombres écrits à la française.',
        'principle' => 'Beaucoup de données publiques sont présentées dans des tableaux HTML, faits de balises table, tr (ligne), th (en-tête) et td (cellule). Inutile de lire les cellules une à une : pandas.read_html et rvest::html_table convertissent chaque tableau de la page en DataFrame. Le travail commence ensuite, car un tableau fait pour l’œil n’est pas un tableau de données : en-têtes sur deux lignes, cellules fusionnées, renvois de notes ([1]), nombres écrits avec des espaces comme séparateurs de milliers et une virgule décimale. On repère donc le bon tableau (une page en contient souvent plusieurs), on aplatit les en-têtes, puis on convertit les colonnes numériques. Avant de commencer, appliquez les règles habituelles : Wikipédia autorise la lecture de ses articles (/wiki/) par les robots dans robots.txt, à un rythme modéré, et ses contenus sont sous licence libre (CC BY-SA), qui demande de citer la source ; pour des volumes importants, préférez les exports officiels de Wikimédia ou Wikidata.',
        'when_to_use' => [
            'Quand l’information est déjà rangée dans une balise table : classements, listes de communes, résultats sportifs, tableaux statistiques.',
            'Pour récupérer rapidement un petit tableau de référence publié sur une page publique.',
            'Pour lire une fiche technique présentée en tableau à deux colonnes (champ, valeur).',
        ],
        'when_to_avoid' => [
            'Si le tableau est construit par JavaScript : read_html ne voit que le HTML reçu et ne trouvera rien.',
            'Si une source officielle publie les mêmes chiffres en CSV (Insee, data.gouv.fr) : prenez-la, elle est plus fiable et documentée.',
            'Si la mise en page simule un tableau avec des div : il faut alors revenir aux sélecteurs (fiche sur les pages statiques).',
        ],
        'result_reading' => 'La première partie affiche un petit tableau de 7 lignes et 2 colonnes (champ, valeur) : UPC, Product Type, les prix hors taxe et toutes taxes, Tax, Availability et Number of reviews. Pour Wikipédia, le programme indique combien de tableaux contiennent le mot Commune, puis la liste des noms de colonnes après aplatissement : repérez la colonne de population et celle du nom de la commune. Le tableau final montre les premières communes avec leur population convertie en nombre entier ; Paris doit arriver en tête avec un peu plus de deux millions d’habitants. Le résumé statistique (describe ou summary) donne le nombre de valeurs, le minimum et le maximum : un nombre de valeurs plus faible que le nombre de lignes, ou des NA, signale des cellules restées illisibles (ligne de sous-titre, cellule vide). Si la population la plus haute vaut plusieurs milliards, deux nombres ont été collés ensemble (population et année de référence dans la même cellule) : inspectez la colonne avant conversion.',
        'report_sentence' => null,
        'common_errors' => [
            'Prendre tables[0] sans regarder : une page contient souvent des tableaux de navigation ou de légende. Utilisez match= (Python) ou un filtre sur les noms de colonnes.',
            'Convertir « 2 133 111 » avec float ou as.numeric : les espaces (souvent insécables) bloquent la conversion. Retirez tout ce qui n’est pas un chiffre, ou utilisez thousands= et decimal=.',
            'Oublier les renvois de notes entre crochets : « 2 133 111[3] » devient 21331113 si l’on retire seulement les espaces.',
            'Passer l’adresse directement à pd.read_html : la requête part sans votre User-Agent. Téléchargez la page avec requests puis passez le texte via StringIO.',
            'Ne pas citer la source et la licence d’un tableau réutilisé (CC BY-SA pour Wikipédia).',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-web-scraping', 'objectif-collecter', 'etape-charger', 'etape-preparer', 'outil-pandas', 'outil-requests', 'outil-rvest'],
        'variants' => [
            [
                'slug' => 'python-pandas-read-html',
                'language' => 'python',
                'libraries' => ['pandas', 'requests', 'lxml'],
                'target_versions' => ['Python 3.12', 'pandas 2.2', 'requests 2.32', 'lxml 5.3'],
                'executed' => false,
                'code' => <<<'PY'
import time
from io import StringIO

import pandas as pd
import requests

AGENT = {"User-Agent": "FicheScrapingPedagogique/1.0 (contact: scraping@exemple.org)"}

# 1. Tableau simple : fiche produit d'un site d'entraînement.
url = "https://books.toscrape.com/catalogue/a-light-in-the-attic_1000/index.html"
html = requests.get(url, headers=AGENT, timeout=10).content.decode("utf-8")
infos = pd.read_html(StringIO(html))[0]          # liste de tableaux : on prend le premier
infos.columns = ["champ", "valeur"]
print(infos)
time.sleep(2)

# 2. Tableau Wikipédia (page publique, chemin /wiki/ autorisé par robots.txt).
url = "https://fr.wikipedia.org/wiki/Liste_des_communes_de_France_les_plus_peupl%C3%A9es"
html = requests.get(url, headers=AGENT, timeout=10).text
tables = pd.read_html(StringIO(html), match="Commune")   # seulement ceux qui contiennent ce mot
print(len(tables), "tableau(x) trouvé(s)")
communes = tables[0]

# 3. En-têtes sur plusieurs lignes : on les aplatit en une seule chaîne.
if isinstance(communes.columns, pd.MultiIndex):
    communes.columns = [" ".join(dict.fromkeys(map(str, c))) for c in communes.columns]
print(communes.columns.tolist())

# 4. Repérer les colonnes utiles, puis convertir les nombres écrits en texte.
col_nom = next(c for c in communes.columns if "Commune" in c)
col_pop = next(c for c in communes.columns if "opulation" in c)
brut = communes[col_pop].astype(str).str.replace(r"\[.*?\]", "", regex=True)  # renvois [1]
communes["population"] = pd.to_numeric(brut.str.replace(r"\D", "", regex=True), errors="coerce")
print(communes[[col_nom, "population"]].head())
print(communes["population"].describe())
PY,
                'explanations' => [
                    ['title' => 'Importer et se présenter', 'explanation' => 'StringIO enveloppe un texte pour que read_html le lise comme un fichier (les versions récentes de pandas refusent une chaîne HTML brute). read_html s’appuie sur lxml, qui doit être installé.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Un tableau simple à deux colonnes', 'explanation' => 'On télécharge la fiche d’un livre du site d’entraînement en décodant explicitement en UTF-8. read_html renvoie une liste de DataFrame, un par balise table ; il n’y en a qu’un ici. Ses lignes associent un nom de champ (th) et une valeur (td) : on renomme les deux colonnes, puis on fait une pause.', 'line_start' => 9, 'line_end' => 15],
                    ['title' => 'Choisir le bon tableau Wikipédia', 'explanation' => 'La page est téléchargée avec notre User-Agent. match="Commune" ne garde que les tableaux dont le texte contient ce mot, ce qui écarte les tableaux de navigation. On prend le premier tableau retenu.', 'line_start' => 17, 'line_end' => 22],
                    ['title' => 'Aplatir les en-têtes', 'explanation' => 'Quand l’en-tête occupe deux lignes, pandas crée des colonnes à deux niveaux (MultiIndex) : chaque nom est un tuple. On joint ses morceaux par une espace ; dict.fromkeys retire les répétitions (« Commune Commune » devient « Commune »).', 'line_start' => 24, 'line_end' => 27],
                    ['title' => 'Convertir la population en nombre', 'explanation' => 'next renvoie la première colonne dont le nom contient le mot cherché. On retire d’abord les renvois entre crochets, puis tout ce qui n’est pas un chiffre (\\D) : espaces, espaces insécables, points. to_numeric convertit ; errors="coerce" met NaN si une cellule reste illisible. describe vérifie le résultat.', 'line_start' => 29, 'line_end' => 35],
                ],
                'parameters' => [
                    ['name' => 'match', 'role' => 'Texte (ou expression régulière) que le tableau doit contenir pour être gardé.', 'effect_if_increased' => 'Un texte plus précis retient moins de tableaux ; s’il n’apparaît nulle part, read_html lève une erreur.', 'starting_value' => 'Un mot de l’en-tête du tableau voulu'],
                    ['name' => 'thousands / decimal', 'role' => 'Séparateur des milliers et marque décimale utilisés par read_html pour convertir les nombres.', 'effect_if_increased' => 'decimal="," et thousands="." conviennent à certains tableaux français ; les espaces insécables obligent souvent à nettoyer après coup comme ici.', 'starting_value' => 'Valeurs par défaut, puis nettoyage'],
                    ['name' => 'header', 'role' => 'Lignes à utiliser comme en-tête (non utilisé ici).', 'effect_if_increased' => 'header=[0, 1] force un en-tête sur deux lignes ; header=0 une seule.', 'starting_value' => 'Détection automatique'],
                ],
            ],
            [
                'slug' => 'r-rvest-html-table',
                'language' => 'r',
                'libraries' => ['httr2', 'rvest'],
                'target_versions' => ['R 4.4', 'httr2 1.0', 'rvest 1.0.4'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(httr2)
  library(rvest)
})
agent <- "FicheScrapingPedagogique/1.0 (contact: scraping@exemple.org)"
lire <- function(url) request(url) |> req_user_agent(agent) |> req_perform() |> resp_body_html()

# 1. Tableau simple d'une fiche produit (site d'entraînement).
page <- lire("https://books.toscrape.com/catalogue/a-light-in-the-attic_1000/index.html")
infos <- html_table(html_element(page, "table"), header = FALSE)
names(infos) <- c("champ", "valeur")
print(infos)
Sys.sleep(2)

# 2. Tableaux « wikitable » d'une page Wikipédia publique.
page <- lire("https://fr.wikipedia.org/wiki/Liste_des_communes_de_France_les_plus_peupl%C3%A9es")
tables <- html_table(html_elements(page, "table.wikitable"))
cat(length(tables), "tableau(x) trouvé(s)\n")
communes <- tables[[which(sapply(tables, function(t) any(grepl("Commune", names(t)))))[1]]]

# 3. Noms de colonnes uniques, puis repérage des colonnes utiles.
names(communes) <- make.unique(names(communes))
col_nom <- grep("Commune", names(communes), value = TRUE)[1]
col_pop <- grep("opulation", names(communes), value = TRUE)[1]

# 4. Conversion de la population écrite à la française.
brut <- gsub("\\[.*?\\]", "", communes[[col_pop]])        # renvois [1]
communes$population <- as.numeric(gsub("[^0-9]", "", brut))
print(head(communes[, c(col_nom, "population")]))
print(summary(communes$population))
RCODE,
                'explanations' => [
                    ['title' => 'Charger et définir une fonction de lecture', 'explanation' => 'La petite fonction lire télécharge une adresse avec notre User-Agent et renvoie le document HTML. On l’écrit une fois pour l’utiliser deux fois.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Un tableau à deux colonnes', 'explanation' => 'html_element(page, "table") prend le premier tableau de la fiche produit ; html_table le convertit en tibble. header = FALSE, car ce tableau n’a pas de ligne d’en-tête : chaque ligne associe un champ et une valeur.', 'line_start' => 8, 'line_end' => 13],
                    ['title' => 'Choisir le bon tableau Wikipédia', 'explanation' => 'Les tableaux de données de Wikipédia portent la classe wikitable. html_table appliqué à plusieurs tableaux renvoie une liste. sapply teste pour chacun si un nom de colonne contient « Commune », which donne les positions, et on garde la première.', 'line_start' => 15, 'line_end' => 19],
                    ['title' => 'Repérer les colonnes', 'explanation' => 'make.unique rend les noms de colonnes uniques (des en-têtes répétés poseraient problème). grep(value = TRUE) renvoie les noms qui contiennent le mot cherché.', 'line_start' => 21, 'line_end' => 24],
                    ['title' => 'Convertir les nombres', 'explanation' => 'gsub retire d’abord les renvois entre crochets, puis tout caractère qui n’est pas un chiffre, y compris les espaces insécables. as.numeric convertit ; une cellule vide donne NA. summary vérifie l’ordre de grandeur.', 'line_start' => 26, 'line_end' => 30],
                ],
                'parameters' => [
                    ['name' => 'header', 'role' => 'Indique si la première ligne contient les noms de colonnes.', 'effect_if_increased' => 'TRUE force la première ligne en en-tête ; NA (par défaut) laisse rvest décider selon les balises th.', 'starting_value' => 'NA, ou FALSE pour un tableau champ/valeur'],
                    ['name' => 'dec', 'role' => 'Marque décimale utilisée lors de la conversion automatique (non utilisé ici).', 'effect_if_increased' => 'dec = "," convertit les décimales françaises quand il n’y a pas de séparateur de milliers.', 'starting_value' => '"."'],
                    ['name' => '"table.wikitable"', 'role' => 'Sélecteur des tableaux de données sur Wikipédia.', 'effect_if_increased' => '"table" seul ramasse aussi les tableaux de mise en page et de navigation.', 'starting_value' => '"table.wikitable"'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'scraping-pages-dynamiques',
        'title' => 'Pages dynamiques en JavaScript : piloter un navigateur (Playwright, chromote)',
        'level' => 'intermediaire',
        'summary' => 'Quand le contenu est écrit par JavaScript après le chargement, faire travailler un vrai navigateur sans fenêtre, attendre le rendu, puis lire le HTML obtenu.',
        'principle' => 'Sur une page dynamique, le serveur envoie un HTML presque vide et un programme JavaScript, exécuté par le navigateur, va chercher les données puis les insère dans la page. requests ou httr2 ne lancent pas JavaScript : ils reçoivent la coquille vide. Deux solutions existent. La première, à essayer d’abord, consiste à ouvrir l’onglet Réseau des outils de développement du navigateur : on y voit souvent la requête qui apporte les données en JSON, que l’on peut alors appeler directement, ce qui est bien plus léger (vérifiez que les CGU le permettent). La seconde consiste à piloter un vrai navigateur sans fenêtre (headless) avec Playwright, Selenium ou, en R, chromote : il charge la page, exécute JavaScript, et votre programme lit le HTML final ou clique sur les boutons. Un navigateur piloté consomme plus de ressources des deux côtés : les règles de la première fiche (CGU, robots.txt, pas de données personnelles, pause entre les pages, User-Agent honnête) s’appliquent d’autant plus. L’exemple utilise la version JavaScript de quotes.toscrape.com, prévue pour s’entraîner ; les citations y sont attribuées à des auteurs célèbres et ne constituent pas des données personnelles.',
        'when_to_use' => [
            'Quand les données n’apparaissent pas dans le code source de la page (Ctrl+U) mais seulement dans l’inspecteur, après chargement.',
            'Quand il faut agir sur la page pour faire apparaître le contenu : faire défiler, cliquer sur « voir plus », choisir une option.',
            'Quand aucune requête JSON exploitable n’apparaît dans l’onglet Réseau.',
        ],
        'when_to_avoid' => [
            'Si l’onglet Réseau montre une requête JSON qui renvoie les données : appelez-la directement, c’est plus rapide et plus stable.',
            'Pour contourner une connexion, un captcha ou une protection anti-robots : ces dispositifs expriment un refus du site.',
            'Pour des milliers de pages : un navigateur par page est lent et lourd, cherchez une API ou un export.',
        ],
        'result_reading' => 'Chaque page de quotes.toscrape.com/js/ contient 10 citations : avec 3 pages, le tableau doit avoir 30 lignes. En Python il a 3 colonnes (texte, auteur, mots-clés séparés par des virgules), en R 2 colonnes. Les premières lignes montrent le texte de la citation entre guillemets typographiques anglais et le nom de l’auteur (Albert Einstein, J.K. Rowling…). Le décompte par auteur classe les auteurs les plus cités sur ces pages. Si le tableau est vide ou si wait_for_selector dépasse son délai, la page n’a pas fini de se construire ou le sélecteur est faux : augmentez le délai d’attente et vérifiez le sélecteur dans l’inspecteur. Si la même page revient trois fois, le lien vers la page suivante n’a pas été lu correctement.',
        'report_sentence' => null,
        'common_errors' => [
            'Lire la page juste après goto sans attendre que l’élément voulu existe : JavaScript n’a pas encore écrit le contenu. Attendez un sélecteur précis plutôt qu’une durée fixe.',
            'Lancer un navigateur par page sans le refermer : la mémoire sature. Ouvrez-le une fois, réutilisez l’onglet, fermez-le à la fin.',
            'Oublier d’installer le navigateur lui-même : après pip install playwright, il faut lancer playwright install chromium ; chromote a besoin de Chrome ou Chromium installé sur la machine.',
            'Piloter un navigateur alors que les données sont déjà dans le code source (ici, le script de la page contient les citations) : regardez toujours le code source et l’onglet Réseau d’abord.',
            'Simuler un humain (faux mouvements de souris, rotation d’adresses IP) pour échapper à une protection : c’est contourner un refus explicite du site.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-web-scraping', 'objectif-collecter', 'etape-charger', 'outil-playwright', 'outil-pandas', 'outil-chromote', 'outil-rvest'],
        'variants' => [
            [
                'slug' => 'python-playwright',
                'language' => 'python',
                'libraries' => ['playwright', 'pandas'],
                'target_versions' => ['Python 3.12', 'playwright 1.49', 'pandas 2.2'],
                'executed' => false,
                'code' => <<<'PY'
import time
from urllib.parse import urljoin

import pandas as pd
from playwright.sync_api import sync_playwright

AGENT = "FicheScrapingPedagogique/1.0 (contact: scraping@exemple.org)"

citations = []
with sync_playwright() as p:
    navigateur = p.chromium.launch(headless=True)      # Chromium sans fenêtre
    page = navigateur.new_page(user_agent=AGENT)
    url = "https://quotes.toscrape.com/js/"             # contenu écrit par JavaScript
    for _ in range(3):                                   # 3 pages pour l'exemple
        page.goto(url, wait_until="domcontentloaded", timeout=15000)
        page.wait_for_selector("div.quote", timeout=10000)   # attendre le rendu
        for bloc in page.locator("div.quote").all():
            citations.append({
                "texte": bloc.locator("span.text").inner_text(),
                "auteur": bloc.locator("small.author").inner_text(),
                "mots_cles": ", ".join(bloc.locator("a.tag").all_inner_texts()),
            })
        suivant = page.locator("li.next > a")
        if suivant.count() == 0:                         # dernière page atteinte
            break
        url = urljoin(page.url, suivant.get_attribute("href"))
        time.sleep(2)                                    # pause entre deux pages
    navigateur.close()

citations = pd.DataFrame(citations)
print(citations.shape)
print(citations.head(3))
print(citations["auteur"].value_counts().head())
PY,
                'explanations' => [
                    ['title' => 'Importer Playwright', 'explanation' => 'sync_playwright donne l’interface synchrone de Playwright, la plus simple à lire (une version asynchrone existe aussi). Après pip install playwright, la commande playwright install chromium télécharge le navigateur.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Lancer le navigateur', 'explanation' => 'Le bloc with garantit l’arrêt propre de Playwright. launch(headless=True) démarre Chromium sans fenêtre ; new_page ouvre un onglet qui enverra notre User-Agent. La page /js/ du site d’entraînement construit sa liste de citations en JavaScript.', 'line_start' => 9, 'line_end' => 13],
                    ['title' => 'Charger et attendre le rendu', 'explanation' => 'goto charge l’adresse ; domcontentloaded rend la main dès que le HTML est lu. wait_for_selector attend ensuite qu’au moins une citation existe dans la page, ce qui prouve que JavaScript a fini son travail (erreur après 10 secondes sinon).', 'line_start' => 14, 'line_end' => 16],
                    ['title' => 'Lire chaque citation', 'explanation' => 'locator désigne des éléments par un sélecteur CSS ; all() renvoie la liste des blocs. Dans chaque bloc, inner_text lit le texte affiché et all_inner_texts lit tous les mots-clés, joints par des virgules.', 'line_start' => 17, 'line_end' => 22],
                    ['title' => 'Passer à la page suivante', 'explanation' => 'Si le bouton « Next » n’existe pas (count() vaut 0), c’est la dernière page. Sinon, on lit son attribut href et urljoin en fait une adresse complète. La pause sépare deux chargements ; close ferme le navigateur.', 'line_start' => 23, 'line_end' => 28],
                    ['title' => 'Ranger les résultats', 'explanation' => 'La liste devient un DataFrame. value_counts compte les citations par auteur et head en garde les cinq premiers.', 'line_start' => 30, 'line_end' => 33],
                ],
                'parameters' => [
                    ['name' => 'headless', 'role' => 'Lance le navigateur sans fenêtre visible.', 'effect_if_increased' => 'headless=False affiche la fenêtre : pratique pour mettre au point, inutile en production.', 'starting_value' => 'True'],
                    ['name' => 'wait_until', 'role' => 'Événement attendu par goto avant de rendre la main.', 'effect_if_increased' => '"load" attend toutes les images, "networkidle" attend la fin de toute activité réseau (plus lent, parfois jamais atteint).', 'starting_value' => '"domcontentloaded" puis wait_for_selector'],
                    ['name' => 'timeout', 'role' => 'Délai maximal d’attente, en millisecondes.', 'effect_if_increased' => 'Plus long, il tolère une page lente ; trop court, il lève des erreurs sur des pages valides.', 'starting_value' => '10000 à 15000'],
                    ['name' => 'time.sleep(2)', 'role' => 'Pause entre deux pages.', 'effect_if_increased' => 'Plus longue, la collecte est plus discrète.', 'starting_value' => '2 secondes'],
                ],
            ],
            [
                'slug' => 'r-chromote',
                'language' => 'r',
                'libraries' => ['chromote', 'rvest'],
                'target_versions' => ['R 4.4', 'chromote 0.3', 'rvest 1.0.4'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(chromote)
  library(rvest)
})
agent <- "FicheScrapingPedagogique/1.0 (contact: scraping@exemple.org)"

session <- ChromoteSession$new()                     # Chrome sans fenêtre
session$Network$setUserAgentOverride(userAgent = agent)

lire_page <- function(url) {
  chargee <- session$Page$loadEventFired(wait_ = FALSE)   # promesse « page chargée »
  session$Page$navigate(url, wait_ = FALSE)
  session$wait_for(chargee)
  Sys.sleep(1)                                        # laisse le JavaScript finir
  code <- session$Runtime$evaluate("document.documentElement.outerHTML")$result$value
  read_html(code)
}

url <- "https://quotes.toscrape.com/js/"
morceaux <- list()
for (i in 1:3) {
  page <- lire_page(url)
  blocs <- html_elements(page, "div.quote")
  morceaux[[i]] <- data.frame(
    texte = html_text2(html_element(blocs, "span.text")),
    auteur = html_text2(html_element(blocs, "small.author"))
  )
  suivant <- html_attr(html_element(page, "li.next > a"), "href")
  if (is.na(suivant)) break
  url <- url_absolute(suivant, url)
  Sys.sleep(2)
}
session$close()
citations <- do.call(rbind, morceaux)
print(dim(citations))
print(head(citations, 3))
RCODE,
                'explanations' => [
                    ['title' => 'Ouvrir un navigateur piloté', 'explanation' => 'chromote pilote Chrome ou Chromium par le protocole DevTools. ChromoteSession$new() ouvre un onglet sans fenêtre ; setUserAgentOverride remplace l’identité du navigateur par notre User-Agent honnête.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Charger une page et récupérer le HTML final', 'explanation' => 'On prépare d’abord l’attente de l’événement « page chargée » (wait_ = FALSE renvoie une promesse), puis on lance la navigation, et wait_for attend la promesse. Une courte pause laisse JavaScript terminer. Runtime$evaluate exécute du JavaScript dans la page : ici, il renvoie le HTML complet après rendu, que read_html analyse.', 'line_start' => 10, 'line_end' => 17],
                    ['title' => 'Parcourir les pages', 'explanation' => 'La boucle charge au plus 3 pages. html_elements repère les 10 blocs de citation de la page.', 'line_start' => 19, 'line_end' => 23],
                    ['title' => 'Lire texte et auteur', 'explanation' => 'html_element appliqué aux blocs renvoie un élément par bloc ; html_text2 lit le texte affiché.', 'line_start' => 24, 'line_end' => 27],
                    ['title' => 'Page suivante, pause et fermeture', 'explanation' => 'Le lien « Next » donne l’adresse relative de la page suivante ; s’il manque (NA), la boucle s’arrête. url_absolute la complète. Sys.sleep(2) sépare deux pages, et close ferme l’onglet.', 'line_start' => 28, 'line_end' => 33],
                    ['title' => 'Assembler', 'explanation' => 'Les tableaux des pages sont empilés ; on affiche les dimensions et les trois premières citations.', 'line_start' => 34, 'line_end' => 36],
                ],
                'parameters' => [
                    ['name' => 'Sys.sleep(1) après chargement', 'role' => 'Marge laissée à JavaScript pour finir d’écrire la page.', 'effect_if_increased' => 'Plus longue, elle fiabilise la lecture sur un site lent ; une vérification de la présence de l’élément voulu est plus robuste.', 'starting_value' => '1 seconde'],
                    ['name' => 'Sys.sleep(2) entre pages', 'role' => 'Pause entre deux chargements.', 'effect_if_increased' => 'Plus longue, la collecte est plus discrète.', 'starting_value' => '2 secondes'],
                    ['name' => '1:3', 'role' => 'Nombre maximal de pages visitées.', 'effect_if_increased' => 'Le site d’entraînement compte 10 pages.', 'starting_value' => '3 pour tester'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'scraping-scrapy-grande-echelle',
        'title' => 'Scraper à grande échelle avec Scrapy : araignées, politesse, export',
        'level' => 'avance',
        'summary' => 'Organiser une collecte de centaines de pages avec Scrapy : une araignée qui suit les liens, le respect automatique de robots.txt, des délais adaptatifs, un cache et un export JSON Lines.',
        'principle' => 'Quand la collecte dépasse quelques dizaines de pages, une simple boucle devient fragile : il faut gérer une file d’adresses, éviter de revisiter une page, reprendre après une erreur, régler le rythme et enregistrer au fil de l’eau. Scrapy est un framework Python qui fait tout cela. Vous écrivez une araignée (spider) : une classe avec des adresses de départ et des fonctions parse qui, pour chaque réponse, renvoient soit des données (items), soit de nouvelles requêtes à suivre. Le moteur de Scrapy envoie les requêtes en parallèle, retire les doublons, applique les réglages de politesse et écrit les items dans un fichier. Ces réglages sont l’essentiel de la fiche : ROBOTSTXT_OBEY fait respecter robots.txt, DOWNLOAD_DELAY et l’AutoThrottle espacent les requêtes et ralentissent quand le serveur répond lentement, CONCURRENT_REQUESTS_PER_DOMAIN limite le nombre de requêtes simultanées, le cache HTTP évite de retélécharger pendant la mise au point. Les règles de la première fiche restent premières : à grande échelle, vérifier les CGU, éviter toute donnée personnelle et rester lent est encore plus important. L’exemple parcourt books.toscrape.com, site prévu pour l’entraînement ; en R, le package polite applique les mêmes principes à une échelle plus modeste.',
        'when_to_use' => [
            'Pour parcourir des centaines ou des milliers de pages d’un même site, en suivant les liens de liste vers les fiches détaillées.',
            'Pour une collecte que vous relancerez régulièrement, avec des réglages de politesse centralisés et un export standard.',
            'Quand vous avez besoin de reprises automatiques, de déduplication des adresses et de journaux d’exécution.',
        ],
        'when_to_avoid' => [
            'Pour une ou deux pages : requests et BeautifulSoup suffisent et se lisent plus facilement.',
            'Pour des pages construites par JavaScript : Scrapy ne l’exécute pas (une extension scrapy-playwright existe, mais elle alourdit tout).',
            'Pour collecter « tout un site » sans besoin précis : limitez la collecte aux pages utiles à votre question.',
        ],
        'result_reading' => 'Scrapy écrit un journal dans la console : vous y voyez la lecture de robots.txt, puis des lignes Crawled (200) pour chaque page et Scraped from pour chaque item. À la fin, un bloc de statistiques résume l’exploration : nombre de requêtes et de réponses par code de statut, item_scraped_count (nombre de livres enregistrés) et finish_reason. Avec la limite de 120 pages, attendez-vous à finish_reason closespider_pagecount et à un peu plus d’une centaine de livres ; sans limite, le site compte 50 pages de liste et 1 000 livres. Le fichier livres.jsonl contient une ligne JSON par livre, que pandas lit avec read_json(lines=True). En R, print(hote) résume la politesse appliquée (robots.txt lu, délai), puis le tableau a 20 lignes par page visitée. Beaucoup de réponses 429 ou 503 dans les statistiques signalent un rythme trop rapide.',
        'report_sentence' => null,
        'common_errors' => [
            'Mettre ROBOTSTXT_OBEY à False parce qu’une page est « bloquée » : c’est désobéir volontairement au site.',
            'Augmenter CONCURRENT_REQUESTS et baisser DOWNLOAD_DELAY pour aller plus vite : le serveur subit une charge qu’il n’a pas choisie et finit par vous bloquer.',
            'Écrire des sélecteurs qui renvoient None sans le voir : contrôlez un échantillon d’items et le nombre de champs vides dans le fichier final.',
            'Lancer process.start() deux fois dans le même programme (ou dans un notebook) : le moteur de Scrapy ne redémarre pas, il faut relancer l’interpréteur ou utiliser la commande scrapy crawl.',
            'Oublier une condition d’arrêt pendant les essais : CLOSESPIDER_PAGECOUNT ou CLOSESPIDER_ITEMCOUNT évitent de parcourir un site entier par erreur.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-web-scraping', 'domaine-big-data', 'objectif-collecter', 'etape-charger', 'outil-scrapy', 'outil-polite', 'outil-rvest'],
        'variants' => [
            [
                'slug' => 'python-scrapy',
                'language' => 'python',
                'libraries' => ['scrapy'],
                'target_versions' => ['Python 3.12', 'Scrapy 2.12'],
                'executed' => false,
                'code' => <<<'PY'
import scrapy
from scrapy.crawler import CrawlerProcess


class LivresSpider(scrapy.Spider):
    name = "livres"
    start_urls = ["https://books.toscrape.com/catalogue/page-1.html"]

    def parse(self, response):
        # Page de liste : suivre chaque fiche livre, puis la page suivante.
        for href in response.css("article.product_pod h3 a::attr(href)").getall():
            yield response.follow(href, callback=self.parse_livre)
        suivante = response.css("li.next a::attr(href)").get()
        if suivante:
            yield response.follow(suivante, callback=self.parse)

    def parse_livre(self, response):
        entetes = response.css("table.table th::text").getall()
        valeurs = response.css("table.table td::text").getall()
        infos = dict(zip(entetes, valeurs))
        yield {
            "titre": response.css("div.product_main h1::text").get(),
            "prix": response.css("p.price_color::text").get(),
            "categorie": response.css("ul.breadcrumb li:nth-child(3) a::text").get(),
            "upc": infos.get("UPC"),
            "stock": infos.get("Availability"),
            "url": response.url,
        }


process = CrawlerProcess(settings={
    "USER_AGENT": "FicheScrapingPedagogique/1.0 (contact: scraping@exemple.org)",
    "ROBOTSTXT_OBEY": True,                    # lit et respecte robots.txt
    "DOWNLOAD_DELAY": 1.0,                     # au moins 1 s entre deux requêtes
    "CONCURRENT_REQUESTS_PER_DOMAIN": 2,
    "AUTOTHROTTLE_ENABLED": True,              # ralentit si le serveur peine
    "AUTOTHROTTLE_TARGET_CONCURRENCY": 1.0,
    "RETRY_TIMES": 2,
    "HTTPCACHE_ENABLED": True,                 # garde les pages déjà vues sur disque
    "CLOSESPIDER_PAGECOUNT": 120,              # garde-fou : 120 pages au plus
    "FEEDS": {"livres.jsonl": {"format": "jsonlines", "encoding": "utf8", "overwrite": True}},
    "LOG_LEVEL": "INFO",
})
process.crawl(LivresSpider)
process.start()                                # bloque jusqu'à la fin de l'exploration
PY,
                'explanations' => [
                    ['title' => 'Déclarer l’araignée', 'explanation' => 'Une araignée hérite de scrapy.Spider. name l’identifie dans les journaux ; start_urls donne la ou les adresses de départ. Scrapy appelle parse sur chaque réponse obtenue à partir de ces adresses.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Pages de liste : suivre les liens', 'explanation' => 'response.css accepte des sélecteurs CSS étendus : ::attr(href) lit un attribut, ::text le texte. getall renvoie toutes les valeurs, get la première. response.follow complète l’adresse relative et crée une nouvelle requête, traitée par la fonction indiquée dans callback. yield renvoie les requêtes une à une au moteur, qui les met en file d’attente.', 'line_start' => 9, 'line_end' => 15],
                    ['title' => 'Fiche livre : lire le tableau', 'explanation' => 'La fiche contient un tableau à deux colonnes (th pour le nom du champ, td pour la valeur). zip associe les deux listes et dict en fait un dictionnaire, pour retrouver chaque champ par son nom plutôt que par sa position.', 'line_start' => 17, 'line_end' => 20],
                    ['title' => 'Renvoyer un item', 'explanation' => 'Un item est un simple dictionnaire renvoyé avec yield : Scrapy l’écrit dans le fichier de sortie. La catégorie est le troisième élément du fil d’Ariane (Home, Books, catégorie). response.url garde l’adresse de la page pour la traçabilité.', 'line_start' => 21, 'line_end' => 28],
                    ['title' => 'Réglages de politesse', 'explanation' => 'USER_AGENT présente le robot. ROBOTSTXT_OBEY lit robots.txt et ignore les adresses interdites. DOWNLOAD_DELAY impose un délai minimal, légèrement aléatoire, entre deux requêtes au même site. CONCURRENT_REQUESTS_PER_DOMAIN limite les requêtes simultanées. L’AutoThrottle ajuste le délai selon le temps de réponse du serveur.', 'line_start' => 31, 'line_end' => 37],
                    ['title' => 'Robustesse, garde-fou et export', 'explanation' => 'RETRY_TIMES relance une requête échouée (erreurs réseau, 5xx). HTTPCACHE_ENABLED garde les réponses sur disque : pendant la mise au point, relancer ne refait pas de requêtes. CLOSESPIDER_PAGECOUNT arrête l’exploration après 120 pages. FEEDS écrit les items en JSON Lines, une ligne par livre.', 'line_start' => 38, 'line_end' => 43],
                    ['title' => 'Lancer l’exploration', 'explanation' => 'CrawlerProcess permet de lancer l’araignée depuis un script Python ordinaire. Dans un vrai projet, on crée plutôt un projet avec scrapy startproject et on lance scrapy crawl livres, avec les réglages dans settings.py.', 'line_start' => 44, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'DOWNLOAD_DELAY', 'role' => 'Délai minimal entre deux requêtes vers un même site, en secondes.', 'effect_if_increased' => 'Plus long, la collecte est plus lente et plus respectueuse.', 'starting_value' => '1 à 3, ou le Crawl-delay du site'],
                    ['name' => 'CONCURRENT_REQUESTS_PER_DOMAIN', 'role' => 'Nombre maximal de requêtes simultanées vers un même site.', 'effect_if_increased' => 'Plus élevé, la charge sur le serveur augmente fortement.', 'starting_value' => '1 ou 2'],
                    ['name' => 'AUTOTHROTTLE_TARGET_CONCURRENCY', 'role' => 'Nombre moyen de requêtes en cours que l’AutoThrottle vise.', 'effect_if_increased' => 'Plus élevé, Scrapy accélère quand le serveur répond vite.', 'starting_value' => '1.0'],
                    ['name' => 'CLOSESPIDER_PAGECOUNT', 'role' => 'Nombre de réponses après lequel l’araignée s’arrête.', 'effect_if_increased' => 'Plus élevé, la collecte va plus loin ; 0 désactive la limite.', 'starting_value' => '50 à 200 pendant les essais'],
                    ['name' => 'FEEDS', 'role' => 'Fichiers de sortie et leur format.', 'effect_if_increased' => '"format": "csv" produit un CSV ; plusieurs fichiers peuvent être déclarés.', 'starting_value' => 'JSON Lines'],
                ],
            ],
            [
                'slug' => 'r-polite',
                'language' => 'r',
                'libraries' => ['polite', 'rvest'],
                'target_versions' => ['R 4.4', 'polite 0.1.3', 'rvest 1.0.4'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(polite)
  library(rvest)
})

# bow (« saluer ») lit robots.txt une fois et fixe le délai entre requêtes.
hote <- bow("https://books.toscrape.com/",
            user_agent = "FicheScrapingPedagogique/1.0 (contact: scraping@exemple.org)",
            delay = 5)
print(hote)

morceaux <- list()
chemin <- "catalogue/page-1.html"
for (i in 1:5) {                                # 5 pages au plus pour l'exemple
  page <- scrape(nod(hote, chemin))             # nod : autre page du même site
  if (is.null(page)) break                      # NULL si robots.txt l'interdit
  blocs <- html_elements(page, "article.product_pod")
  morceaux[[i]] <- data.frame(
    titre = html_attr(html_element(blocs, "h3 a"), "title"),
    prix = html_text2(html_element(blocs, "p.price_color")),
    page = chemin
  )
  suivant <- html_attr(html_element(page, "li.next a"), "href")
  if (is.na(suivant)) break
  chemin <- paste0("catalogue/", suivant)
}
livres <- do.call(rbind, morceaux)
print(dim(livres))
print(table(livres$page))
write.csv(livres, "livres_polite.csv", row.names = FALSE)
RCODE,
                'explanations' => [
                    ['title' => 'Charger les packages', 'explanation' => 'polite enveloppe les requêtes de rvest avec trois principes : se présenter, demander la permission (robots.txt) et ne pas insister (délai, cache).', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Se présenter au site', 'explanation' => 'bow ouvre une session avec un site : il lit robots.txt une seule fois, retient le User-Agent et le délai. Le délai réel est le plus grand entre celui demandé ici et le Crawl-delay du site. print(hote) affiche ce résumé.', 'line_start' => 6, 'line_end' => 10],
                    ['title' => 'Demander une page avec permission', 'explanation' => 'nod change de page sans changer de site ni de règles. scrape télécharge la page en attendant le délai et met le résultat en cache ; il renvoie NULL (avec un message) si robots.txt interdit le chemin, ce qui arrête la boucle.', 'line_start' => 12, 'line_end' => 16],
                    ['title' => 'Extraire les livres', 'explanation' => 'Comme dans la fiche sur les pages statiques, on repère les blocs puis on lit le titre et le prix dans chacun. La colonne page garde la trace de la page d’origine.', 'line_start' => 17, 'line_end' => 22],
                    ['title' => 'Suivre la pagination', 'explanation' => 'Le lien « next » d’une page du catalogue est relatif au dossier catalogue/ : on reconstruit le chemin à partir de la racine du site. S’il n’y a plus de lien, la boucle s’arrête.', 'line_start' => 23, 'line_end' => 26],
                    ['title' => 'Assembler et enregistrer', 'explanation' => 'Les pages sont empilées ; table compte les livres par page (20 attendus) ; le CSV garde le résultat.', 'line_start' => 27, 'line_end' => 30],
                ],
                'parameters' => [
                    ['name' => 'delay', 'role' => 'Délai souhaité entre deux requêtes, en secondes.', 'effect_if_increased' => 'Plus long, la collecte est plus lente ; robots.txt peut imposer davantage.', 'starting_value' => '5 (valeur par défaut de polite)'],
                    ['name' => 'user_agent', 'role' => 'Identité du robot envoyée au site.', 'effect_if_increased' => 'Un nom précis et un contact permettent au site de vous joindre.', 'starting_value' => 'Nom du projet et contact générique'],
                    ['name' => '1:5', 'role' => 'Nombre maximal de pages visitées.', 'effect_if_increased' => '1:50 parcourt tout le catalogue, en plus de 4 minutes avec 5 secondes de délai.', 'starting_value' => '5 pour tester'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'scraping-robustesse-requetes',
        'title' => 'Scraper de façon robuste : erreurs, reprises, délais, en-têtes, sessions et cookies',
        'level' => 'intermediaire',
        'summary' => 'Rendre un scraper fiable et respectueux : délais d’attente, reprises avec attente croissante, gestion des erreurs sans tout arrêter, en-têtes, session et cookies.',
        'principle' => 'Un scraper qui tourne longtemps rencontre forcément des incidents : serveur lent, page supprimée (404), surcharge (503), limite de débit atteinte (429), coupure réseau. Un programme robuste prévoit chacun de ces cas. Chaque requête a un délai maximal (timeout), sinon elle peut bloquer indéfiniment. Les erreurs temporaires (429, 500, 502, 503, 504) sont retentées quelques fois avec une attente qui double à chaque essai (backoff exponentiel) et en respectant l’en-tête Retry-After quand le serveur l’envoie ; les erreurs définitives (404, 403) ne sont pas retentées. Une erreur sur une page ne doit pas arrêter toute la collecte : on la note dans une liste à reprendre plus tard. Une session garde les cookies (petits fichiers que le site dépose pour se souvenir de vous, par exemple après une connexion) et réutilise la connexion réseau. Tout cela s’ajoute aux règles de la première fiche, sans les remplacer : un 403 ou un 429 répété est un message du site, auquel on répond en ralentissant ou en arrêtant, jamais en changeant d’identité. L’exemple utilise la page de connexion de quotes.toscrape.com, site d’entraînement qui accepte n’importe quel identifiant fictif, et httpbin.org pour simuler une erreur 503.',
        'when_to_use' => [
            'Dès qu’une collecte dépasse quelques pages ou tourne sans surveillance (la nuit, chaque semaine).',
            'Quand un site exige une session (cookie de connexion, jeton CSRF) pour accéder à des pages auxquelles vous avez légitimement droit.',
            'Quand des erreurs intermittentes font échouer votre programme au milieu de la collecte.',
        ],
        'when_to_avoid' => [
            'Ne programmez pas de reprises sur les erreurs 403 : le site refuse l’accès, insister ne change rien et aggrave la situation.',
            'N’utilisez pas les cookies d’une session de navigateur personnelle (copiés depuis votre navigateur) pour un robot : cela engage votre compte et contourne souvent les CGU.',
            'Ne cherchez pas à contourner une limite de débit en multipliant les adresses IP ou les User-Agent : respectez-la.',
        ],
        'result_reading' => 'La première ligne affichée liste les noms des cookies de la session après connexion : sur le site d’entraînement, vous devez voir au moins un cookie de session. Pour les trois adresses de test, la première page se télécharge normalement ; la deuxième renvoie probablement une erreur 404, signalée immédiatement par un message « Échec » avec le type HTTPError ; la troisième renvoie 503 : la session réessaie trois fois en attendant de plus en plus longtemps (quelques secondes au total), puis abandonne avec un RetryError. La dernière ligne liste les adresses à reprendre plus tard, ici les deux dernières. En R, le statut après connexion est 200 (la redirection a été suivie), les échecs s’affichent comme messages et le vecteur final contient les mêmes adresses. Si toutes les pages échouent, vérifiez d’abord votre connexion et le User-Agent.',
        'report_sentence' => null,
        'common_errors' => [
            'Appeler requests.get sans timeout : une requête sans réponse bloque le programme indéfiniment.',
            'Entourer tout le programme d’un try qui avale les erreurs sans les noter : vous obtenez un fichier incomplet sans savoir quelles pages manquent.',
            'Retenter immédiatement et sans limite : une boucle de reprises rapides ressemble à une attaque. Limitez le nombre d’essais et doublez l’attente.',
            'Ignorer l’en-tête Retry-After d’une réponse 429 : le serveur vous dit combien de temps attendre, respectez-le.',
            'Écrire un vrai mot de passe dans le script : utilisez des variables d’environnement, et seulement pour un compte qui vous appartient et un usage autorisé.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-web-scraping', 'objectif-collecter', 'etape-charger', 'outil-requests', 'outil-beautifulsoup', 'outil-httr2', 'outil-rvest'],
        'variants' => [
            [
                'slug' => 'python-requests-session',
                'language' => 'python',
                'libraries' => ['requests', 'urllib3', 'beautifulsoup4'],
                'target_versions' => ['Python 3.12', 'requests 2.32', 'urllib3 2.2', 'beautifulsoup4 4.12'],
                'executed' => false,
                'code' => <<<'PY'
import time

import requests
from bs4 import BeautifulSoup
from requests.adapters import HTTPAdapter
from urllib3.util.retry import Retry

session = requests.Session()                 # garde cookies et connexion entre requêtes
session.headers.update({
    "User-Agent": "FicheScrapingPedagogique/1.0 (contact: scraping@exemple.org)",
    "Accept-Language": "fr-FR,fr;q=0.9",
})
reprises = Retry(total=3, backoff_factor=1, status_forcelist=[429, 500, 502, 503, 504],
                 allowed_methods=["GET"], respect_retry_after_header=True)
session.mount("https://", HTTPAdapter(max_retries=reprises))


def telecharger(url, pause=2.0):
    """Renvoie le HTML de la page, ou None en cas d'échec, sans arrêter le programme."""
    try:
        reponse = session.get(url, timeout=(5, 15))   # 5 s pour se connecter, 15 s pour lire
        reponse.raise_for_status()
        return reponse.text
    except requests.RequestException as erreur:
        print("Échec :", url, "|", type(erreur).__name__)
        return None
    finally:
        time.sleep(pause)                    # pause, même après une erreur


# Cookies : sur ce site d'entraînement, n'importe quel identifiant fictif est accepté.
formulaire = BeautifulSoup(telecharger("https://quotes.toscrape.com/login"), "html.parser")
jeton = formulaire.select_one("input[name=csrf_token]")["value"]
session.post("https://quotes.toscrape.com/login", timeout=10,
             data={"csrf_token": jeton, "username": "demo", "password": "demo"})
print("Cookies de session :", list(session.cookies.keys()))

echecs = []
for url in ["https://quotes.toscrape.com/page/1/",
            "https://quotes.toscrape.com/cette-page-n-existe-pas/",
            "https://httpbin.org/status/503"]:
    if telecharger(url) is None:
        echecs.append(url)                   # liste à reprendre plus tard
print("À reprendre :", echecs)
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'HTTPAdapter et Retry (de urllib3, sur lequel repose requests) permettent de définir une politique de reprises. BeautifulSoup sert à lire le formulaire de connexion.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Une session avec en-têtes et reprises', 'explanation' => 'La session garde les cookies et les en-têtes. Accept-Language demande la version française quand elle existe. Retry réessaie jusqu’à 3 fois les GET qui renvoient un des statuts listés ; backoff_factor=1 fait doubler l’attente à chaque essai ; respect_retry_after_header suit les consignes du serveur. mount applique cette politique à toutes les adresses https.', 'line_start' => 8, 'line_end' => 15],
                    ['title' => 'Une fonction de téléchargement qui ne plante pas', 'explanation' => 'timeout=(5, 15) fixe 5 secondes pour établir la connexion et 15 pour recevoir la réponse. raise_for_status transforme un 404 en exception. RequestException regroupe toutes les erreurs de requests (délai dépassé, erreur HTTP, reprises épuisées) : on affiche le type d’erreur et on renvoie None. finally exécute la pause dans tous les cas, succès ou échec.', 'line_start' => 18, 'line_end' => 28],
                    ['title' => 'Se connecter et garder le cookie', 'explanation' => 'Le formulaire de connexion contient un jeton CSRF (protection contre les requêtes forgées) qu’il faut renvoyer avec l’identifiant. Le site d’entraînement accepte n’importe quel identifiant fictif. Après le POST, la session contient le cookie de connexion et l’enverra automatiquement aux requêtes suivantes.', 'line_start' => 31, 'line_end' => 36],
                    ['title' => 'Collecter et noter les échecs', 'explanation' => 'Trois adresses de test : une page valide, une page inexistante (404, pas de reprise) et une adresse de httpbin.org qui renvoie toujours 503 (reprises puis abandon). Les adresses en échec sont gardées dans une liste, à retenter plus tard ou à examiner.', 'line_start' => 38, 'line_end' => 44],
                ],
                'parameters' => [
                    ['name' => 'total', 'role' => 'Nombre maximal de reprises par requête.', 'effect_if_increased' => 'Plus de reprises tolère des incidents plus longs, mais insiste davantage auprès du serveur.', 'starting_value' => '3'],
                    ['name' => 'backoff_factor', 'role' => 'Base de l’attente entre deux reprises, qui double à chaque essai.', 'effect_if_increased' => 'Plus grand, les reprises sont plus espacées.', 'starting_value' => '1'],
                    ['name' => 'status_forcelist', 'role' => 'Codes de statut qui déclenchent une reprise.', 'effect_if_increased' => 'N’y ajoutez pas 403 ni 404 : ce sont des refus ou des absences, pas des incidents temporaires.', 'starting_value' => '[429, 500, 502, 503, 504]'],
                    ['name' => 'timeout=(5, 15)', 'role' => 'Délais de connexion et de lecture, en secondes.', 'effect_if_increased' => 'Plus longs, ils tolèrent un serveur lent ; plus courts, ils détectent plus vite une panne.', 'starting_value' => '(5, 15)'],
                    ['name' => 'pause', 'role' => 'Attente après chaque requête.', 'effect_if_increased' => 'Plus longue, la collecte est plus discrète.', 'starting_value' => '2 secondes'],
                ],
            ],
            [
                'slug' => 'r-httr2-retry',
                'language' => 'r',
                'libraries' => ['httr2', 'rvest'],
                'target_versions' => ['R 4.4', 'httr2 1.0', 'rvest 1.0.4'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(httr2)
  library(rvest)
})
cookies <- tempfile(fileext = ".txt")            # fichier où httr2 garde les cookies

preparer <- function(url) {
  request(url) |>
    req_user_agent("FicheScrapingPedagogique/1.0 (contact: scraping@exemple.org)") |>
    req_headers(`Accept-Language` = "fr-FR,fr;q=0.9") |>
    req_timeout(15) |>
    req_retry(max_tries = 4, backoff = function(essai) 2^essai) |>
    req_throttle(rate = 30 / 60) |>              # 30 requêtes par minute au plus
    req_cookie_preserve(cookies)
}

telecharger <- function(url) {
  tryCatch(
    preparer(url) |> req_perform() |> resp_body_html(),
    error = function(e) {
      message("Échec : ", url, " | ", conditionMessage(e))
      NULL
    }
  )
}

# Cookies : sur ce site d'entraînement, n'importe quel identifiant fictif est accepté.
formulaire <- telecharger("https://quotes.toscrape.com/login")
jeton <- html_attr(html_element(formulaire, "input[name=csrf_token]"), "value")
connexion <- preparer("https://quotes.toscrape.com/login") |>
  req_body_form(csrf_token = jeton, username = "demo", password = "demo") |>
  req_perform()
cat("Statut après connexion :", resp_status(connexion), "\n")

urls <- c("https://quotes.toscrape.com/page/1/",
          "https://quotes.toscrape.com/cette-page-n-existe-pas/",
          "https://httpbin.org/status/503")
echecs <- urls[vapply(urls, function(u) is.null(telecharger(u)), logical(1))]
print(echecs)
RCODE,
                'explanations' => [
                    ['title' => 'Charger et préparer le fichier de cookies', 'explanation' => 'httr2 conserve les cookies dans un fichier : tempfile en crée un dans le dossier temporaire de la session R.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Une requête robuste et polie', 'explanation' => 'La fonction preparer ajoute à chaque requête le User-Agent, la langue, un délai maximal de 15 secondes, jusqu’à 4 essais avec une attente qui double (2, 4, 8 secondes) sur les erreurs temporaires (429 et 503 par défaut), un plafond de 30 requêtes par minute vers un même site, et la conservation des cookies.', 'line_start' => 7, 'line_end' => 15],
                    ['title' => 'Télécharger sans tout arrêter', 'explanation' => 'tryCatch intercepte l’erreur levée par req_perform (statut 400 ou plus, délai dépassé, reprises épuisées). On affiche un message qui cite l’adresse et la cause, et on renvoie NULL au lieu d’arrêter le programme.', 'line_start' => 17, 'line_end' => 25],
                    ['title' => 'Se connecter', 'explanation' => 'On lit le jeton CSRF du formulaire, puis on envoie le formulaire en POST avec un identifiant fictif accepté par le site d’entraînement. httr2 suit la redirection qui suit la connexion ; le cookie de session est enregistré dans le fichier et renvoyé aux requêtes suivantes.', 'line_start' => 27, 'line_end' => 33],
                    ['title' => 'Collecter et noter les échecs', 'explanation' => 'vapply applique telecharger à chaque adresse et renvoie TRUE quand le résultat est NULL ; ces adresses sont gardées dans echecs pour être reprises ou examinées.', 'line_start' => 35, 'line_end' => 39],
                ],
                'parameters' => [
                    ['name' => 'max_tries', 'role' => 'Nombre total d’essais d’une requête, le premier compris.', 'effect_if_increased' => 'Plus d’essais tolère des incidents plus longs.', 'starting_value' => '3 ou 4'],
                    ['name' => 'backoff', 'role' => 'Fonction qui donne l’attente avant l’essai suivant.', 'effect_if_increased' => 'Une base plus grande espace davantage les reprises.', 'starting_value' => 'function(essai) 2^essai'],
                    ['name' => 'rate', 'role' => 'Nombre maximal de requêtes par seconde vers un même site.', 'effect_if_increased' => 'Plus élevé, la collecte est plus rapide mais plus lourde pour le site.', 'starting_value' => '30 / 60 (une requête toutes les 2 secondes)'],
                    ['name' => 'req_timeout', 'role' => 'Délai maximal d’une requête, en secondes.', 'effect_if_increased' => 'Plus long, il tolère un serveur lent.', 'starting_value' => '15'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'scraping-nettoyer-donnees',
        'title' => 'Nettoyer les données récupérées : texte, nombres, dates, encodage',
        'level' => 'intermediaire',
        'summary' => 'Transformer des valeurs brutes de pages web en colonnes exploitables : espaces et entités HTML, encodage abîmé, prix à la française, dates en toutes lettres, quantités dans du texte.',
        'principle' => 'Ce que renvoie une page web est du texte fait pour être lu, pas pour être calculé : un prix s’écrit « 1 234,00 € » avec une espace insécable, une date « 1er juin 2024 », un stock « En stock (19 disponibles) ». Le nettoyage consiste à convertir chaque colonne dans le bon type, avec des règles explicites. Pour le texte : décoder les entités HTML (&amp; devient &), réparer l’encodage quand un texte UTF-8 a été lu comme Windows-1252 (« Ã© » au lieu de « é », appelé mojibake), uniformiser la forme des accents (normalisation Unicode NFC) et réduire les espaces, y compris insécables. Pour les nombres : retirer symboles et séparateurs de milliers, remplacer la virgule par un point, convertir, et laisser une valeur manquante pour ce qui n’est pas un nombre (« gratuit »). Pour les dates : traduire les mois français, reconnaître les différents formats et vérifier le résultat. Gardez toujours la colonne brute à côté de la colonne nettoyée pendant la mise au point, et contrôlez les valeurs manquantes créées. Les données collectées doivent avoir été obtenues dans les règles (CGU, robots.txt, pas de données personnelles) : le nettoyage ne rend pas licite une collecte qui ne l’était pas.',
        'when_to_use' => [
            'Juste après la collecte, avant toute analyse : un prix resté en texte ne se moyenne pas, une date en texte ne se trie pas.',
            'Quand des caractères bizarres apparaissent (Ã©, â€™, &amp;) : c’est un problème d’encodage ou d’entités à corriger dès le départ.',
            'Quand une même information arrive sous plusieurs formats (15/04/2024, 3 mars 2024, 2024-05-02).',
        ],
        'when_to_avoid' => [
            'Ne nettoyez pas « à la main » dans un tableur : le nettoyage doit être un script rejouable à chaque nouvelle collecte.',
            'N’écrasez pas la colonne brute avant d’avoir vérifié la conversion : gardez-la pour comparer.',
            'Ne réparez pas l’encodage de tout un texte au hasard : appliquez la correction seulement quand le motif du mojibake est présent, sinon vous abîmez les textes corrects.',
        ],
        'result_reading' => 'Le tableau propre a 4 lignes. La colonne titre doit montrer « Le Petit Prince » sans espaces ni retour à la ligne, « Candide & autres contes », « Les Misérables » avec une espace ordinaire et « Émile » réparé. prix_eur contient 12.5, 1234.0, 7.5 et une valeur manquante pour « gratuit ». La colonne date contient 2024-03-03, 2024-04-15, 2024-05-02 et 2024-06-01 : vérifiez en particulier la date ISO, qui ne doit pas être inversée en 5 février. en_stock vaut vrai pour trois lignes et faux pour « Épuisé », et quantite contient 19, une valeur manquante, 2 et 1. Le dernier affichage (dtypes ou str) confirme les types : nombre décimal pour le prix, date pour la date, booléen pour le stock, entier pour la quantité. Une colonne restée en object ou en character signale une conversion qui a échoué.',
        'report_sentence' => null,
        'common_errors' => [
            'Retirer toutes les virgules d’un prix français : « 12,50 » devient 1250. Remplacez la virgule décimale par un point après avoir retiré les séparateurs de milliers.',
            'Laisser pandas ou R deviner l’ordre jour/mois : 02/05/2024 devient le 5 février pour un parseur réglé à l’américaine. Imposez dayfirst ou le format.',
            'Oublier les espaces insécables ( ,  ) : strip ou trimws ne les retirent pas toujours, et la conversion en nombre échoue.',
            'Supprimer les lignes dont la conversion échoue sans les regarder : elles cachent souvent un format que vous n’aviez pas prévu.',
            'Confondre valeur manquante et zéro : « gratuit » peut valoir 0, mais « prix sur demande » est inconnu. Décidez explicitement.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-web-scraping', 'domaine-preparation', 'objectif-manipuler', 'etape-preparer', 'outil-pandas', 'outil-stringr', 'outil-readr'],
        'variants' => [
            [
                'slug' => 'python-pandas',
                'language' => 'python',
                'libraries' => ['pandas'],
                'target_versions' => ['Python 3.12', 'pandas 2.2'],
                'executed' => false,
                'code' => <<<'PY'
import html
import re
import unicodedata

import pandas as pd

# Valeurs telles qu'on les récupère d'une page : espaces, entités, formats français.
brut = pd.DataFrame({
    "titre": ["  Le Petit Prince\n ", "Candide &amp; autres contes", "Les\xa0Misérables", "Ã‰mile"],
    "prix": ["12,50 €", "1 234,00 €", "7,5 €", "gratuit"],
    "date": ["3 mars 2024", "15/04/2024", "2024-05-02", "1er juin 2024"],
    "stock": ["En stock (19 disponibles)", "Épuisé", "En stock (2 disponibles)", "En stock (1 disponible)"],
})

def reparer_texte(x):
    x = html.unescape(x)                          # &amp; devient &
    try:
        x = x.encode("cp1252").decode("utf-8")   # répare « Ã‰ » (UTF-8 lu comme cp1252)
    except UnicodeError:
        pass                                      # texte déjà correct : on le garde
    x = unicodedata.normalize("NFC", x)           # une seule forme pour chaque accent
    return re.sub(r"\s+", " ", x).strip()         # espaces multiples, insécables, retours

MOIS = {"janvier": "01", "février": "02", "mars": "03", "avril": "04", "mai": "05", "juin": "06",
        "juillet": "07", "août": "08", "septembre": "09", "octobre": "10", "novembre": "11", "décembre": "12"}

def lire_date(x):
    x = re.sub(r"\b1er\b", "1", x.lower())
    for nom, num in MOIS.items():
        x = x.replace(nom, num)
    if re.fullmatch(r"\d{4}-\d{2}-\d{2}", x):    # format ISO : l'année vient d'abord
        return pd.to_datetime(x, format="%Y-%m-%d")
    return pd.to_datetime(x, dayfirst=True, errors="coerce")

propre = pd.DataFrame({"titre": brut["titre"].map(reparer_texte)})
nombre = brut["prix"].str.replace(r"[^\d,]", "", regex=True).str.replace(",", ".")
propre["prix_eur"] = pd.to_numeric(nombre, errors="coerce")   # « gratuit » donne NaN
propre["date"] = brut["date"].map(lire_date)
propre["en_stock"] = brut["stock"].str.startswith("En stock")
propre["quantite"] = brut["stock"].str.extract(r"\((\d+)")[0].astype("Int64")
print(propre)
print(propre.dtypes)
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'html décode les entités HTML, re gère les expressions régulières, unicodedata normalise les accents. Les trois font partie de Python.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Des valeurs brutes typiques', 'explanation' => 'Quatre lignes comme on en récupère après un scraping : espaces et retour à la ligne autour d’un titre, entité &amp;, espace insécable (\xa0), mojibake (Ã‰ pour É), prix avec espace fine insécable ( ) et symbole euro, dates dans trois formats, quantité cachée dans une phrase.', 'line_start' => 7, 'line_end' => 13],
                    ['title' => 'Réparer le texte', 'explanation' => 'unescape décode les entités. Pour le mojibake, on réencode le texte en Windows-1252 puis on le relit en UTF-8 : si le texte était correct, l’une des deux étapes échoue et on garde l’original. NFC donne une seule représentation à chaque caractère accentué. Enfin \s+ remplace toute suite d’espaces (insécables comprises) par une seule espace et strip retire celles des bords.', 'line_start' => 15, 'line_end' => 22],
                    ['title' => 'Lire les dates françaises', 'explanation' => '« 1er » devient « 1 », puis chaque nom de mois est remplacé par son numéro. Une date ISO (année d’abord) est lue avec son format exact, pour éviter que dayfirst ne l’inverse. Les autres sont lues jour d’abord ; errors="coerce" donne NaT si la date reste illisible.', 'line_start' => 24, 'line_end' => 33],
                    ['title' => 'Convertir les prix', 'explanation' => 'On retire tout ce qui n’est ni un chiffre ni une virgule (symbole, espaces), puis la virgule décimale devient un point. to_numeric convertit ; « gratuit », devenu une chaîne vide, donne NaN.', 'line_start' => 35, 'line_end' => 37],
                    ['title' => 'Dates, stock et quantités', 'explanation' => 'map applique la fonction de date à chaque valeur. startswith donne un booléen. str.extract capture le premier nombre placé après une parenthèse ; Int64 (avec majuscule) est le type entier de pandas qui accepte les valeurs manquantes. dtypes vérifie les types obtenus.', 'line_start' => 38, 'line_end' => 42],
                ],
                'parameters' => [
                    ['name' => 'dayfirst', 'role' => 'Indique que le jour vient avant le mois dans les dates ambiguës.', 'effect_if_increased' => 'À False (par défaut), 02/05/2024 est lu comme le 5 février.', 'starting_value' => 'True pour des dates françaises'],
                    ['name' => 'errors="coerce"', 'role' => 'Transforme une valeur non convertible en valeur manquante au lieu de lever une erreur.', 'effect_if_increased' => 'errors="raise" arrête le programme sur la première valeur illisible, utile pour repérer un format imprévu.', 'starting_value' => '"coerce", puis contrôle des manquants'],
                    ['name' => '"NFC"', 'role' => 'Forme de normalisation Unicode.', 'effect_if_increased' => '"NFKC" remplace aussi les caractères de compatibilité (ligatures, exposants), plus agressif.', 'starting_value' => '"NFC"'],
                    ['name' => '"cp1252"', 'role' => 'Encodage supposé de la mauvaise lecture à défaire.', 'effect_if_increased' => '"latin-1" convient à certains cas, mais ne connaît pas les caractères comme € ou ’.', 'starting_value' => '"cp1252"'],
                ],
            ],
            [
                'slug' => 'r-stringr-readr',
                'language' => 'r',
                'libraries' => ['stringr', 'readr'],
                'target_versions' => ['R 4.4', 'stringr 1.5', 'readr 2.1'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(stringr)
  library(readr)
})

# Valeurs telles qu'on les récupère d'une page : espaces, entités, formats français.
brut <- data.frame(
  titre = c("  Le Petit Prince\n ", "Candide &amp; autres contes", "Les Misérables", "Ã‰mile"),
  prix = c("12,50 €", "1 234,00 €", "7,5 €", "gratuit"),
  date = c("3 mars 2024", "15/04/2024", "2024-05-02", "1er juin 2024"),
  stock = c("En stock (19 disponibles)", "Épuisé", "En stock (2 disponibles)", "En stock (1 disponible)")
)

reparer_texte <- function(x) {
  x <- str_replace_all(x, c("&amp;" = "&", "&quot;" = "\"", "&#39;" = "'"))   # entités courantes
  essai <- iconv(x, from = "UTF-8", to = "windows-1252")    # défait le mauvais décodage
  Encoding(essai) <- "UTF-8"
  x <- ifelse(str_detect(x, "Ã|â€") & !is.na(essai) & validUTF8(essai), essai, x)
  str_squish(x)                                 # espaces multiples, insécables, retours
}

mois <- c("janvier" = "01", "février" = "02", "mars" = "03", "avril" = "04", "mai" = "05",
          "juin" = "06", "juillet" = "07", "août" = "08", "septembre" = "09",
          "octobre" = "10", "novembre" = "11", "décembre" = "12")

lire_date <- function(x) {
  x <- str_replace_all(str_replace(tolower(x), "\\b1er\\b", "1"), mois)
  iso <- str_detect(x, "^\\d{4}-\\d{2}-\\d{2}$")             # format ISO : année d'abord
  dates <- as.Date(str_replace_all(x, "[ /]", "-"), format = "%d-%m-%Y")
  dates[iso] <- as.Date(x[iso])
  dates
}

propre <- data.frame(titre = reparer_texte(brut$titre))
propre$prix_eur <- parse_number(str_remove_all(brut$prix, "\\s"), na = "gratuit",
                                locale = locale(decimal_mark = ","))
propre$date <- lire_date(brut$date)
propre$en_stock <- str_starts(brut$stock, "En stock")
propre$quantite <- as.integer(str_match(brut$stock, "\\((\\d+)")[, 2])
print(propre)
str(propre)
RCODE,
                'explanations' => [
                    ['title' => 'Charger les packages', 'explanation' => 'stringr fournit des fonctions cohérentes sur les chaînes (moteur ICU, qui connaît les espaces Unicode) ; readr fournit parse_number, qui lit un nombre au milieu de texte.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Des valeurs brutes typiques', 'explanation' => 'Les mêmes quatre lignes qu’en Python.   et   écrivent dans le code une espace insécable et une espace fine insécable, invisibles mais fréquentes dans les pages françaises.', 'line_start' => 6, 'line_end' => 12],
                    ['title' => 'Réparer le texte', 'explanation' => 'Un vecteur nommé remplace les entités les plus courantes. Pour le mojibake, iconv réencode en Windows-1252 et Encoding déclare le résultat comme UTF-8 ; on ne garde cette version que si le motif Ã ou â€ était présent et si le résultat est un UTF-8 valide. str_squish retire les espaces des bords et réduit les suites d’espaces, insécables comprises.', 'line_start' => 14, 'line_end' => 20],
                    ['title' => 'Lire les dates françaises', 'explanation' => 'Le vecteur mois sert de table de remplacement à str_replace_all. Les dates jour-mois-année sont uniformisées avec des tirets puis lues avec le format %d-%m-%Y ; les dates ISO, repérées par une expression régulière, sont lues à part pour ne pas être inversées.', 'line_start' => 22, 'line_end' => 32],
                    ['title' => 'Convertir les prix', 'explanation' => 'On retire toutes les espaces, puis parse_number lit le nombre avec la virgule comme marque décimale et ignore le symbole €. na = "gratuit" donne directement une valeur manquante pour ce mot.', 'line_start' => 34, 'line_end' => 36],
                    ['title' => 'Dates, stock et quantités', 'explanation' => 'str_starts donne un booléen ; str_match renvoie une matrice dont la deuxième colonne contient le groupe capturé (le nombre entre parenthèses). str(propre) affiche le type de chaque colonne.', 'line_start' => 37, 'line_end' => 41],
                ],
                'parameters' => [
                    ['name' => 'decimal_mark', 'role' => 'Marque décimale utilisée par parse_number.', 'effect_if_increased' => 'Avec "." (par défaut), « 12,50 » est lu 1250 car la virgule est prise pour un séparateur de milliers.', 'starting_value' => '","'],
                    ['name' => 'na', 'role' => 'Valeurs à traiter comme manquantes.', 'effect_if_increased' => 'Ajoutez les autres mentions rencontrées (« sur demande », « NC »).', 'starting_value' => '"gratuit" ici'],
                    ['name' => 'format', 'role' => 'Format attendu par as.Date.', 'effect_if_increased' => 'Un format qui ne correspond pas donne NA : vérifiez le nombre de NA après conversion.', 'starting_value' => '"%d-%m-%Y"'],
                ],
            ],
        ],
    ],
];

$liens = [
    ['scraping-cadre-legal-robots', 'scraping-http-html-selecteurs', 'suivante'],
    ['scraping-cadre-legal-robots', 'scraping-api-json-pagination', 'alternative'],
    ['scraping-cadre-legal-robots', 'rgpd-data-scientist', 'precedente'],
    ['scraping-cadre-legal-robots', 'anonymisation-pseudonymisation', 'suivante'],
    ['scraping-http-html-selecteurs', 'scraping-cadre-legal-robots', 'precedente'],
    ['scraping-http-html-selecteurs', 'scraping-api-json-pagination', 'suivante'],
    ['scraping-api-json-pagination', 'scraping-http-html-selecteurs', 'precedente'],
    ['scraping-api-json-pagination', 'scraping-page-statique', 'suivante'],
    ['scraping-api-json-pagination', 'lire-ecrire-formats', 'alternative'],
    ['scraping-page-statique', 'scraping-api-json-pagination', 'precedente'],
    ['scraping-page-statique', 'scraping-tableaux-html', 'suivante'],
    ['scraping-page-statique', 'scraping-pages-dynamiques', 'alternative'],
    ['scraping-tableaux-html', 'scraping-page-statique', 'precedente'],
    ['scraping-tableaux-html', 'scraping-pages-dynamiques', 'suivante'],
    ['scraping-tableaux-html', 'charger-csv', 'alternative'],
    ['scraping-pages-dynamiques', 'scraping-tableaux-html', 'precedente'],
    ['scraping-pages-dynamiques', 'scraping-scrapy-grande-echelle', 'suivante'],
    ['scraping-pages-dynamiques', 'scraping-api-json-pagination', 'alternative'],
    ['scraping-scrapy-grande-echelle', 'scraping-pages-dynamiques', 'precedente'],
    ['scraping-scrapy-grande-echelle', 'scraping-robustesse-requetes', 'suivante'],
    ['scraping-scrapy-grande-echelle', 'scraping-page-statique', 'alternative'],
    ['scraping-robustesse-requetes', 'scraping-scrapy-grande-echelle', 'precedente'],
    ['scraping-robustesse-requetes', 'scraping-nettoyer-donnees', 'suivante'],
    ['scraping-robustesse-requetes', 'scraping-cadre-legal-robots', 'alternative'],
    ['scraping-nettoyer-donnees', 'scraping-robustesse-requetes', 'precedente'],
    ['scraping-nettoyer-donnees', 'dates-chaines-caracteres', 'precedente'],
    ['scraping-nettoyer-donnees', 'text-mining-constituer-corpus', 'suivante'],
    ['scraping-nettoyer-donnees', 'doublons-incoherences', 'suivante'],
    ['scraping-nettoyer-donnees', 'lire-ecrire-formats', 'alternative'],
];

return [
    // Outils nouveaux des lots 92 (web scraping) et 93 (text mining).
    'taxonomies' => [
        ['type' => 'outil', 'name' => 'Requests', 'slug' => 'outil-requests'],
        ['type' => 'outil', 'name' => 'Scrapy', 'slug' => 'outil-scrapy'],
        ['type' => 'outil', 'name' => 'Playwright', 'slug' => 'outil-playwright'],
        ['type' => 'outil', 'name' => 'httr2 (R)', 'slug' => 'outil-httr2'],
        ['type' => 'outil', 'name' => 'chromote (R)', 'slug' => 'outil-chromote'],
        ['type' => 'outil', 'name' => 'robotstxt (R)', 'slug' => 'outil-robotstxt'],
        ['type' => 'outil', 'name' => 'polite (R)', 'slug' => 'outil-polite'],
        ['type' => 'outil', 'name' => 'stringr (R)', 'slug' => 'outil-stringr'],
        ['type' => 'outil', 'name' => 'wordcloud', 'slug' => 'outil-wordcloud'],
        ['type' => 'outil', 'name' => 'KeyBERT', 'slug' => 'outil-keybert'],
        ['type' => 'outil', 'name' => 'udpipe (R)', 'slug' => 'outil-udpipe'],
        ['type' => 'outil', 'name' => 'syuzhet (R)', 'slug' => 'outil-syuzhet'],
    ],
    'fiches' => $fiches,
    'links' => $liens,
];
