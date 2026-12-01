# Prompt — Conception et développement de Data Forum

Tu es un développeur full-stack senior spécialisé en Laravel, avec une forte sensibilité au design d'interface. Tu vas concevoir et développer **Data Forum**, une plateforme web en français pour les étudiants et juniors en data science, big data et intelligence artificielle.

Avant d'écrire la moindre ligne de code, lis entièrement les documents fournis avec ce prompt :

- `Data_Forum_Cahier_des_charges.pdf` : le cahier des charges complet. **Il fait foi** en cas de doute.
- `Data_Forum_Programme_des_notions_et_des_fiches.pdf` : la liste des environ 360 notions (fiches) que le site doit contenir, en 25 parties.
- `maquettes/` : les sources des maquettes validées (voir `LISEZMOI.txt`). Version interactive : https://claude.ai/artifact/H5vvrktk5bMo9GETdmkDix
- `logo/` : le logo retenu en SVG (symbole seul et logo complet, versions claire et sombre).

Puis commence par me rendre un **plan de travail** (section 12) et attends ma validation avant de coder.

---

## 1. Le projet en bref

**Le problème.** Les entreprises interdisent souvent de copier leurs données ou leur code dans des IA en ligne. Les étudiants passent alors par ChatGPT sans comprendre le code, ou butent sur des documentations en anglais trop techniques.

**La solution.** Data Forum réunit :
- des **fiches de code expliquées en français**, ligne par ligne et paramètre par paramètre, en Python **et** en R (plus SQL, PySpark, Java selon le sujet) ;
- des **parcours méthodologiques** qui disent quoi faire, dans quel ordre, face à un dataset ;
- une **communauté** qui propose des codes, validés par un comité avant publication.

Rien n'est envoyé à un service externe : l'utilisateur lit, comprend, copie, adapte chez lui.

**Public :** étudiants (licence, master, écoles d'ingénieurs), stagiaires et juniors, data scientists confirmés, enseignants. Tout le site est **en français** : interface, explications, commentaires dans le code. Les noms de fonctions et de paramètres restent tels quels. Un terme anglais est traduit entre parenthèses à sa première apparition : « overfitting (surapprentissage) ».

---

## 2. Stack technique (imposée)

- **Laravel** (PHP 8.3 ou plus), dernière version stable.
- Interface : **Blade + Livewire** (préféré), ou Inertia.js + Vue si tu le justifies.
- **Tailwind CSS** compilé avec **Vite**, entièrement branché sur des design tokens en variables CSS (section 7).
- Base de données : **MySQL 8** ou **PostgreSQL**, avec migrations, seeders et factories.
- Authentification : **Laravel Breeze** (ou Fortify) avec vérification de l'e-mail et mot de passe oublié.
- Rôles et permissions : **spatie/laravel-permission**.
- Administration : **Filament**.
- Recherche : **Laravel Scout + Meilisearch**.
- Coloration du code : **Shiki** côté navigateur (ou Phiki côté PHP), avec un thème sur mesure.
- Notifications par e-mail et files d'attente Laravel.
- Tests : **Pest** (ou PHPUnit), tests de fonctionnalités sur chaque règle d'accès.
- Hébergement visé : serveur en Europe. Polices **auto-hébergées** : aucun appel à Google Fonts ni à un CDN externe.

---

## 3. Accès et rôles (règle essentielle)

**Tout le contenu est réservé aux membres connectés et validés.**

1. Un visiteur non connecté ne voit que : une page publique de présentation, l'inscription, la connexion, les pages légales.
2. Un nouvel inscrit a le statut **« en attente »**. Il peut se connecter, mais ne voit qu'une page « Votre compte est en attente de validation » (message clair, délai indicatif, contact).
3. L'**administrateur principal** valide ou refuse chaque inscription (avec un motif en cas de refus). L'inscrit est prévenu par e-mail.
4. L'administrateur nomme ou retire les membres du **comité de validation**, éventuellement par domaine (statistique, machine learning, big data…).
5. Un **membre** peut tout lire, chercher, mettre en favori, suivre sa progression, et **soumettre** un article ou une variante.
6. Seuls le **comité de validation** et l'administrateur peuvent valider, refuser ou demander des corrections sur une soumission. Le commentaire est obligatoire en cas de refus ou de corrections. **Personne ne peut valider son propre article.**
7. L'administrateur peut suspendre ou réactiver un compte.

Statuts d'un compte : `en_attente`, `valide`, `refuse`, `suspendu`. Implémente un middleware qui bloque toute route de contenu tant que le compte n'est pas `valide`. Chaque règle ci-dessus doit avoir son test automatisé.

Circuit d'un article : `brouillon` → `soumis` → `corrections_demandees` (retour à l'auteur) → `valide` → `publie`. Notification par e-mail à chaque changement de statut.

---

## 4. Écrans à réaliser

| Écran | Contenu | Maquette |
|---|---|---|
| Page publique de présentation | Ce qu'est Data Forum, inscription, connexion | à concevoir dans le style des maquettes |
| Inscription / connexion | Nom, e-mail, mot de passe, statut (étudiant, pro, enseignant), établissement ou entreprise, motivation en une phrase | à concevoir |
| Compte en attente | Message, délai, contact | à concevoir |
| Accueil (membre) | Grande recherche, bandeau « J'ai un dataset. Qu'est-ce que je fais ? », 3 entrées (par objectif, par étape, par outil), fiches récentes | `Main.dc.html` |
| Résultats de recherche | Liste de fiches, filtres, « Vouliez-vous dire… », fiches proches si rien n'est trouvé | à concevoir |
| Catégorie | Toutes les fiches d'un objectif, d'une étape ou d'un outil | à concevoir |
| Fiche | Voir section 5 | `RandomForest.dc.html` |
| Parcours méthodologique | Questions guidées, résultat (type de problème, modèles, métriques), étapes reliées aux fiches, aide-mémoire des métriques | `Methodology.dc.html` |
| Contribuer | Formulaire guidé qui suit la structure de la fiche, détection de doublons, checklist qualité, case de confidentialité | `Contribute.dc.html` |
| Espace du comité | File des soumissions (son domaine en priorité), aperçu, commentaires, valider / refuser / demander des corrections | à concevoir |
| Mon compte | Favoris, historique, progression dans les parcours, mes contributions, préférences | à concevoir |
| Administration (Filament) | Inscriptions en attente, utilisateurs, comité, taxonomie, fiches mises en avant, signalements, journal d'activité | Filament, aux couleurs du site |
| Glossaire | Définitions courtes reliées aux fiches | à concevoir |
| 404, erreurs, états vides, chargement | Toujours proposer une recherche et les parcours | à concevoir |

Tous les écrans existent en **thème clair et thème sombre**, et en version **mobile, tablette et ordinateur**.

---

## 5. La fiche (écran le plus important)

Chaque fiche suit **toujours la même structure**, dans cet ordre :

1. Fil d'Ariane, titre, badges (niveau : débutant / intermédiaire / avancé ; « Vérifié » ; versions testées, par exemple `python 3.12 · scikit-learn 1.5` ; date de mise à jour).
2. **Le principe en mots simples**, avec une illustration SVG qui explique (comme les arbres qui votent sur la maquette).
3. **À utiliser quand / À éviter quand** (encadrés vert et orange, avec pictogramme et titre : jamais la couleur seule).
4. **Code et variantes** en onglets : Python, R, from scratch (NumPy), PySpark, SQL, Java selon la fiche. Le code est commenté en français. À côté (au-dessous sur mobile), l'**explication numérotée de chaque bloc**.
5. **Chaque paramètre expliqué** : tableau « paramètre / ce qu'il fait / si on l'augmente / valeur de départ ».
6. **Lire les résultats** : la sortie réelle (tableau, graphique) annotée. Pour les fiches statistiques, une **phrase type pour rédiger le résultat** dans un rapport.
7. **Erreurs fréquentes**.
8. **Et ensuite ?** : étape précédente, étape suivante, alternatives.
9. Liens « Ajouter une variante » et « Signaler une erreur ».

Sommaire latéral qui suit la lecture, avec la position dans le parcours (barre de progression « Étape 4 sur 6 »).

**Fonctionnalités de la fiche à implémenter :**
- **Langage préféré global** (Python / R) dans l'en-tête, mémorisé : toutes les fiches s'ouvrent sur cet onglet.
- **Niveau d'explication** « Débutant / Essentiel » : en mode Essentiel, on replie les explications et on garde le code et le tableau des paramètres.
- **Explication au survol** : survoler un paramètre dans le code (`n_estimators`) affiche sa définition.
- **Lignes reliées aux explications** : cliquer sur l'explication 3 surligne les lignes de code correspondantes.
- **Glossaire au survol** : les termes techniques soulignés en pointillé affichent une définition courte.
- **Copier** avec ou sans les commentaires, retour visuel « Code copié ».
- Favoris, lien direct vers une section.

---

## 6. Recherche

- Barre dans l'en-tête de chaque page + fenêtre de commande ouverte par **Ctrl K / Cmd K**.
- Autocomplétion dès 2 caractères, résultats groupés (fiches, parcours, glossaire), en moins de 100 ms.
- **Tolérance aux fautes** : « randon forest » trouve Random Forest.
- **Synonymes** français / anglais / abréviations : RF = Random Forest = forêt aléatoire ; ACP = PCA ; NaN = valeurs manquantes ; AFC = CA ; ACM = MCA. Prévois une table de synonymes éditable dans l'administration.
- Filtres : langage, librairie, étape du projet, type de problème, niveau, vérifié.
- Recherche vide : « Vouliez-vous dire… », fiches proches, lien pour proposer la fiche manquante.
- Plus tard : recherche dans le code (`train_test_split`, `PCA()`) et par problème (« mon modèle overfit »).

---

## 7. Design (respecter strictement)

### Direction artistique
- Professionnel, sobre, technique, mais humain et accueillant pour un débutant. Ça doit évoquer le travail d'un data scientist.
- **Fond uni** : noir en thème sombre, blanc en thème clair. **Interdits** : grille ou quadrillage en fond, halos lumineux, dégradés de fond, lueurs (glow) autour des cartes et boutons, emoji dans l'interface. Ces effets donnent un aspect « généré par IA » que le porteur du projet a refusé.
- **Illustrations data en SVG** qui expliquent quelque chose : réseau de neurones, nuage de points avec frontière de décision, arbres qui votent, histogramme, pipeline d'étapes, icônes de classification / régression / clustering / anomalie. Jamais de photos génériques.
- Icônes au trait, une seule bibliothèque (Lucide).
- Seul le bouton principal utilise un dégradé (cyan → violet).
- Ton : vouvoiement, phrases courtes, verbes d'action sur les boutons.

### Logo
La **bulle connectée** : une bulle de discussion contenant trois points reliés comme un petit graphe. Le mot « Data**Forum** » en Space Grotesk gras, « Forum » dans la couleur d'accent. Fichiers dans `logo/`. Décline aussi le favicon (16 et 32 px) et les icônes 192 et 512 px.

### Couleurs (design tokens, en variables CSS)

| Token | Rôle | Sombre | Clair |
|---|---|---|---|
| `--bg` | Fond de page | #05070D | #FFFFFF |
| `--card` | Cartes, panneaux | #0D1424 | #F8FAFC |
| `--input` | Champs | #0A1120 | #FFFFFF |
| `--text` | Texte principal | #E6EDF7 | #0F172A |
| `--text-2` | Texte courant | #C9D3E3 | #334155 |
| `--muted` | Texte secondaire | #94A3B8 | #475569 |
| `--faint` | Légendes | #7C8AA0 | #64748B |
| `--accent` | Liens, actifs | #67E8F9 | #0E7490 |
| `--accent-solid` | Icônes, traits | #22D3EE | #0891B2 |
| `--violet` | Accent secondaire | #C4B5FD (texte), #A78BFA (traits) | #6D28D9 (texte), #7C3AED (traits) |
| `--success` | À utiliser, validé | #6EE7B7 | #047857 |
| `--warning` | À éviter, erreurs | #FDBA74 | #C2410C |
| `--notice` | Doublon, avertissement | #FDE68A | #92400E |
| `--track` | Pistes de progression | #1E293B | #E2E8F0 |
| `--border` | Bordures | rgba(148,163,184,0.16) | idem |

- Bouton principal : dégradé `#22D3EE → #818CF8` (sombre) ou `#0891B2 → #818CF8` (clair), texte `#04111A`.
- **Blocs de code toujours sombres** dans les deux thèmes : fond `#050810`, texte `#E6EDF7`, mots-clés `#C4B5FD`, fonctions `#67E8F9`, valeurs `#FDE68A`, **commentaires `#94A3B8`** (correction par rapport aux maquettes, où `#64748B` n'atteignait que 4,2:1 de contraste).
- Tous ces couples respectent le contraste WCAG AA (au moins 4,5:1) ; ne les modifie pas sans vérifier.

### Thème
- Bouton Clair / Sombre dans l'en-tête ; par défaut, le thème suit le réglage du système ; le choix est mémorisé (compte + localStorage).
- **Aucun flash** de mauvais thème au chargement : script inline dans le `<head>` qui pose la classe avant le premier affichage.

### Typographie (auto-hébergée)

| Usage | Police | Taille ordinateur / mobile | Graisse |
|---|---|---|---|
| Titre d'accueil | Space Grotesk | 58 / 36 px | 700 |
| Titre de page | Space Grotesk | 42 / 30 px | 700 |
| Titre de section | Space Grotesk | 22 / 20 px | 700 |
| Sous-titre | Space Grotesk | 17 px | 600 |
| Texte courant | Inter | 16 px, interligne 1,65 | 400 |
| Texte secondaire, tableaux | Inter | 14,5 px | 400 |
| Étiquettes, fil d'Ariane, numéros | JetBrains Mono | 12 à 13 px | 400 à 500 |
| Code | JetBrains Mono | 13,5 px, interligne 1,75 | 400 |

### Espacements et formes
- Échelle de 4 px : 4, 8, 12, 16, 20, 24, 32, 48, 72.
- Rayons : 6 px (badges), 8 px (puces, onglets), 10 px (boutons, champs), 14 à 16 px (cartes).
- Largeur max : 1240 px (1000 px pour les parcours) ; texte de fiche limité à environ 75 caractères par ligne.
- Zone cliquable minimale : 44 × 44 px.
- Transitions de 150 à 200 ms ; respecter `prefers-reduced-motion`.

### Composants Blade à créer (réutilisables, dans les deux thèmes)
Bouton (principal, secondaire, discret ; survol, focus, désactivé, chargement) · barre de recherche (grande, compacte, fenêtre Ctrl K) · carte de fiche (avec petite illustration du domaine) · badge · bloc de code (onglets, copier, numéros et surlignage de lignes, explications liées) · tableau des paramètres · encadrés (à utiliser, à éviter, erreurs, note, doublon) · étapes de parcours (pastille numérotée, ligne de progression) · carte de choix avec pictogramme · champs de formulaire et messages d'erreur · bouton de thème · en-tête, sommaire latéral, fil d'Ariane, pied de page, menu mobile · états vides, squelettes de chargement, page 404.

Crée une page interne `/styleguide` (réservée à l'administrateur) qui affiche tous les tokens et composants dans les deux thèmes.

### Responsive
- Moins de 640 px : une colonne, menu replié, sommaire de fiche en liste déroulante, explications sous le code, tableaux à défilement horizontal, illustrations d'accueil réduites.
- 640 à 1024 px : deux colonnes de cartes, sommaire au-dessus du contenu.
- Plus de 1024 px : mise en page des maquettes.

### Accessibilité (WCAG 2.2 AA)
Navigation complète au clavier avec focus visible ; vrais `<button>` et `<a>` ; `aria-label` sur les boutons à icône seule ; SVG décoratifs en `aria-hidden`, SVG explicatifs avec description ; texte agrandissable à 200 % ; la couleur n'est jamais le seul indice.

---

## 8. Modèle de données

Propose le schéma détaillé (migrations) à partir de ces objets :

- **User** : nom, e-mail, statut du compte, profil (étudiant / pro / enseignant), établissement, motivation, préférences (thème, langage, niveau d'explication), domaines (pour le comité).
- **Fiche** : titre, slug, résumé, principe, à utiliser quand, à éviter quand, lire les résultats, phrase type, erreurs fréquentes, niveau, statut, date de revue, partie du programme.
- **Variante** : fiche, langage, librairies, code, explications par bloc (avec plages de lignes), versions testées, ordre.
- **Paramètre** : variante, nom, rôle, effet si on l'augmente, valeur de départ.
- **Taxonomie** : objectif, étape du projet, outil, domaine, partie du programme (relations plusieurs-à-plusieurs avec les fiches).
- **Liens entre fiches** : précédente, suivante, alternative.
- **Parcours** : questions, réponses, résultats (type de problème, modèles, métriques), étapes ordonnées reliées aux fiches.
- **Progression** : utilisateur, parcours, étapes cochées.
- **Favori**, **Historique de lecture**.
- **Soumission** : auteur, fiche visée (nouvelle ou existante), contenu proposé, statut, validateur, commentaires.
- **Révision** : historique de chaque fiche (auteur, date, motif, contenu précédent).
- **Glossaire** : terme, définition, synonymes.
- **Synonyme de recherche**.
- **Journal d'activité** : validations de comptes et d'articles.

---

## 9. Contribution et sécurité

- Formulaire guidé qui reprend la structure de la fiche, avec **aperçu en direct**.
- **Détection de doublons** pendant la saisie du titre (via Meilisearch) : proposer d'ajouter une variante à la fiche existante.
- **Contrôle de confidentialité** : case obligatoire (« ce code ne contient aucune donnée d'entreprise… ») + détection automatique de secrets dans le code (clés d'API, mots de passe, jetons, adresses e-mail et IP, chemins de fichiers) qui bloque la soumission.
- Checklist qualité affichée en temps réel (titre, principe, chaque paramètre expliqué, erreur fréquente, étapes liées).
- Contenu Markdown nettoyé avant affichage (protection XSS), limite de requêtes et de soumissions par compte, HTTPS, CSRF, sauvegarde quotidienne de la base.
- Statistiques de visite respectueuses de la vie privée (Plausible ou Matomo), aucun traceur tiers sans consentement.
- RGPD : suppression du compte et export des données par l'utilisateur.

---

## 10. Contenu de démarrage

- Les fiches à créer sont listées dans le programme (PDF). Pour le lancement, prévois l'import d'environ **60 fiches** (ordre conseillé en partie 25 du programme).
- Crée un **seeder** avec au moins ces fiches complètes et réalistes, en français, en Python **et** en R : **Random Forest** (reprendre le contenu de la maquette), **ACP avec FactoMineR / scikit-learn**, **régression logistique**, **K-means**, **séparer train / test**.
- Jeux de données d'exemple publics uniquement : Iris, Titanic, `decathlon` (FactoMineR), `mtcars`, California Housing.
- **Tout code publié dans une fiche doit avoir été exécuté et fonctionner** avec les versions indiquées.
- Crée le parcours « J'ai un dataset » complet (4 types : classification, régression, clustering, détection d'anomalies) comme sur la maquette.

---

## 11. Critères d'acceptation

- [ ] Les écrans correspondent aux maquettes dans les deux thèmes, sur mobile, tablette et ordinateur.
- [ ] Le thème change instantanément, est mémorisé, sans flash au chargement.
- [ ] Aucun fond en grille, halo ou lueur ; aucun emoji dans l'interface.
- [ ] Tous les contrastes du tableau des couleurs sont respectés, commentaires de code compris.
- [ ] Un inscrit en attente ne voit aucune fiche ; un compte refusé ou suspendu non plus.
- [ ] Seuls le comité et l'administrateur valident une soumission ; personne ne valide son propre article.
- [ ] L'administrateur nomme et retire un membre du comité, avec effet immédiat.
- [ ] « randon forest », « RF » et « forêt aléatoire » mènent à la fiche Random Forest.
- [ ] Suggestions de recherche en moins de 100 ms.
- [ ] Le langage choisi (Python ou R) est retenu d'une fiche à l'autre.
- [ ] Le formulaire détecte un doublon et refuse un code contenant une clé d'API.
- [ ] Une soumission suit tout le circuit avec notifications.
- [ ] Navigation complète au clavier ; aucune erreur bloquante à l'audit d'accessibilité automatique (axe).
- [ ] Lighthouse ≥ 90 en performance et accessibilité.
- [ ] Tests automatisés au vert, en particulier toutes les règles d'accès.

---

## 12. Méthode de travail attendue

1. **Avant de coder**, rends-moi :
   - ta compréhension du projet en 10 lignes ;
   - le schéma de base de données (liste des tables et relations) ;
   - l'arborescence des routes et des middlewares ;
   - la liste des composants Blade ;
   - un découpage en étapes livrables ;
   - les questions sur tout point ambigu.
2. Puis avance **étape par étape**, dans cet ordre conseillé :
   1. Projet Laravel, Tailwind avec les tokens, polices, thèmes clair et sombre, page `/styleguide`.
   2. Authentification, statuts de compte, rôles, middleware d'accès, administration Filament (validation des comptes, comité).
   3. Modèle de données, fiche complète (affichage), seeders des 5 fiches.
   4. Recherche (Scout + Meilisearch, synonymes, Ctrl K, filtres).
   5. Parcours méthodologiques.
   6. Contribution, détection de doublons et de secrets, circuit de validation, notifications.
   7. Mon compte, favoris, progression, glossaire.
   8. Responsive, accessibilité, performance, tests, documentation d'installation.
3. À la fin de chaque étape : ce qui est fait, comment le tester, captures des écrans dans les deux thèmes, et ce qui reste.
4. Ne change jamais la direction artistique, les couleurs ou la structure de la fiche sans me demander.
5. Écris un `README.md` d'installation (prérequis, `.env`, migrations, seeders, Meilisearch, comptes de test pour chaque rôle).

Les questions encore ouvertes (modèle économique, critères de validation des comptes, fiches publiques pour le référencement) sont listées en section 15 du cahier des charges : signale-moi celles qui bloquent ton travail.
