# Data Forum : suivi de progression

## Décisions et références
- Le journal est créé à la demande de l’utilisateur et sera mis à jour à chaque étape.
- Consultés : `PROMPT_agent_Data_Forum.md`, le cahier des charges (21 pages), le programme des notions (35 pages) et `Data Forum : maquettes.pdf` (8 pages).
- Le plan de travail a été présenté puis validé.
- La piste de logo retenue dans les maquettes est « la bulle connectée » ; les SVG du logo ne sont pas fournis séparément.
- La visibilité de fiches publiques pour le référencement reste à décider. En attendant, seuls les membres validés auront accès au contenu.
- Les critères et le délai de validation des comptes restent à définir avant la mise en production.
- À la demande de l’utilisateur, le projet continue sur PHP 8.2.12 avec Laravel 12 (dérogation à la cible PHP 8.3+).

## Étape 1 : Socle et design system
- Terminée : squelette Laravel 12, page d’accueil publique, layout Blade, composants UI, tokens CSS, thèmes clair/sombre, polices locales, interactions de thème/recherche/menu mobile et route `/styleguide` réservée aux administrateurs.
- Tests de l’étape : compilation Vite réussie ; 4 tests passent (7 assertions). La page a également été vérifiée en clair, en sombre et à 390 px.
- La recherche reste une coquille visuelle jusqu’à l’étape 4. L’accès admin au styleguide est maintenant protégé par le rôle et le statut du compte.

## Étape 2 : Terminée (parcours techniques)
- Authentification Fortify en français : inscription, connexion, vérification d’e-mail et réinitialisation du mot de passe.
- À l’inscription, nom, e-mail, statut, établissement/entreprise et motivation sont validés ; le compte commence `en_attente`, est connecté et reçoit un e-mail de vérification.
- La zone membre et le styleguide sont protégés par authentification, statut `valide` et adresse e-mail vérifiée. Les pages de statut expliquent les états attente, refus et suspension.
- Rôles `admin`, `comite` et `membre` via Spatie. Le panneau Filament `/admin` gère les demandes, le refus avec motif obligatoire, la suspension/réactivation et la nomination/retrait du comité.
- Les décisions d’acceptation, refus et suspension déclenchent un e-mail. En local, les e-mails sont consignés dans `storage/logs/laravel.log`.
- L’administrateur local de test est créé par le seeder en environnement local/testing. En production, un administrateur initial requiert les variables `DATAFORUM_ADMIN_NAME`, `DATAFORUM_ADMIN_EMAIL` et `DATAFORUM_ADMIN_PASSWORD`.
- Ajout de tests pour l’inscription, la vérification d’e-mail, les quatre états d’accès, les permissions admin, les décisions et les rôles.
- Validation : 18 tests passent (57 assertions), les migrations passent sous SQLite en mémoire, Pint et la compilation Vite réussissent. Les formulaires ont été vérifiés en thèmes clair et sombre, ainsi qu’à 390 px.
- Restant avant mise en production : choisir le délai indicatif et le contact à afficher aux personnes en attente, configurer puis tester un vrai SMTP. La nomination par domaine pourra s’ajouter avec la taxonomie si elle est retenue.

## Étape 3 : Modèle et premières fiches (socle technique terminé)
- Schéma créé pour les fiches, variantes de code, explications par plages de lignes, paramètres, taxonomies et liens précédent/suivant/alternative. Le thème, le langage préféré et le niveau d’explication sont enregistrés dans les préférences du compte.
- Seeder idempotent avec cinq fiches en français : Random Forest, ACP, régression logistique, K-means et séparation entraînement/test. Chaque fiche a ses variantes Python et R, paramètres, explications, erreurs fréquentes, usages et liens pédagogiques.
- Les dix variantes ont été extraites de la base migrée et exécutées : Python 3.13.5 avec scikit-learn 1.9.0 ; R 4.5.2 avec FactoMineR 2.12, randomForest 4.7-1.2 ou R de base. Les sorties observées sont stockées avec les versions testées. La variante randomForest a produit un avertissement non bloquant indiquant que le binaire du package a été compilé sous R 4.5.3.
- Les fiches restent volontairement en brouillon jusqu’à leur revue éditoriale ; les administrateurs et le comité peuvent les prévisualiser. Le catalogue et les détails sont derrière l’authentification, la validation du compte et la vérification d’adresse e-mail.
- Écrans réalisés : catalogue, détail structuré, illustrations SVG, paramètres, sorties, sommaire, liens entre fiches, préférences persistantes de thème et de langage, mode d’explication Essentiel, survol des paramètres, surlignage des blocs et copie du code avec ou sans commentaires.
- Validation : 24 tests passent (429 assertions), Pint et `npm run build` réussissent. Vérification navigateur effectuée sur ordinateur et à 390 px ; aucun débordement horizontal, préférences thème/langage/niveau conservées, explications repliées et lignes surlignées, copie confirmée.
- Étape 3 terminée pour le socle technique et les exemples exécutables. La revue éditoriale et la publication des cinq brouillons restent à faire ; le glossaire interactif et le circuit de contribution restent aux étapes suivantes.

## Étape 4 : Recherche (intégration réalisée)
- Laravel Scout et le client Meilisearch sont installés ; l’index des fiches inclut titres, contenus, langages, bibliothèques, niveaux, étapes, objectifs et statut de vérification.
- Seules les fiches publiées sont indexables. Recherche et suggestions sont protégées par les contrôles d’authentification, de validation du compte et de vérification de l’adresse.
- Synonymes français/anglais et sigles de départ ajoutés (RF, ACP/PCA, Random Forest, K-means, régression logistique, séparation entraînement/test) ; ils sont modifiables dans l’administration.
- La fenêtre Ctrl+K interroge les suggestions dès deux caractères ; une page de résultats propose les filtres langage, bibliothèque, étape, objectif, niveau et relecture.
- Configuration Meilisearch et commandes d’indexation documentées dans le README. Les brouillons actuels ne produisent aucun résultat tant qu’ils ne sont pas publiés.
- Validation : 28 tests passent (450 assertions), Pint, `composer validate` et `npm run build` réussissent. L’accueil et la fenêtre de recherche ont été vérifiés dans le navigateur à 375 px sans débordement horizontal.
- Limite de recette : Meilisearch n’est pas installé ou démarré dans cet environnement ; la tolérance réelle à la faute (« randon forest ») et la synchronisation de l’index restent à vérifier une fois le service lancé.

## Étape 5 : Parcours méthodologiques (intégration réalisée)
- Schéma et seeders ajoutés pour quatre parcours : classification, régression, clustering et détection d’anomalies. Chaque parcours propose cinq étapes ordonnées, des modèles et des métriques expliqués ; les étapes se relient aux fiches existantes sans exposer celles encore en brouillon.
- Le guide « J’ai un dataset » pose trois questions ; les choix incompatibles (par exemple une métrique de régression pour une classification) sont rejetés côté serveur. Les réponses et étapes réalisées sont sauvegardées par membre, et la progression est privée.
- Page d’accueil et espace membre reliés au guide ; résultat adapté au type de problème et à la disponibilité d’étiquettes, avec avertissements méthodologiques.
- Validation : 32 tests passent (501 assertions), dont 4 tests ciblés du parcours ; Pint et `npm run build` réussissent. La vue guide/résultat est couverte par les tests HTTP ; le navigateur a vérifié l’accueil mobile à l’étape précédente.

## Étape 6 : Contribution et revue (intégration réalisée)
- Formulaire guidé pour nouvelle fiche ou variante d’une fiche publiée ; aperçu échappé, checklist qualité, confirmation de confidentialité, progression de correction et recherche des doublons par Scout/Meilisearch.
- Contrôle serveur avant persistance : secrets et mots de passe, jetons, clés privées, e-mails, IP et chemins de fichiers ; les erreurs ne réaffichent pas les valeurs détectées et ne les conservent pas dans l’ancien formulaire.
- Soumissions privées visibles par leur auteur et par le comité/admin ; commentaires requis pour un refus ou une demande de corrections ; l’auteur ne peut pas examiner sa propre soumission.
- La validation crée et publie une nouvelle fiche ou rattache une variante à la fiche ciblée. Les notifications base de données/e-mail préviennent les relecteurs, puis l’auteur à chaque décision. Limitation de débit sur les soumissions et la recherche de doublons.
- Validation : 43 tests passent (553 assertions), dont 11 tests ciblés (52 assertions) pour le flux complet, l’accès privé, les notifications, l’interdiction d’auto-validation, les variantes et la détection des données sensibles. Pint et `npm run build` réussissent.
- Vérification navigateur effectuée sur le formulaire à 1440 px et 390 px : la recherche de doublons et l’aperçu s’actualisent, sans débordement horizontal sur mobile.
- Limite de recette : l’index Scout `collection` est couvert par les tests ; Meilisearch n’est pas démarré dans cet environnement. Vérifier la détection de doublons avec le service actif avant déploiement.

## Étape 7 : Glossaire et compte membre (intégration réalisée)
- Glossaire de 25 notions initiales, avec définitions, synonymes, liens vers fiches, recherche insensible aux accents et aux variantes, et résultats regroupés avec les fiches et parcours.
- Les fiches annotent les notions liées au clavier et au survol via des définitions échappées ; les pages du glossaire et les résultats ne révèlent que les fiches publiées.
- Le compte membre affiche les favoris, les huit dernières fiches consultées et les cinq progressions récentes ; les membres peuvent retirer un favori ou effacer leur historique.
- Les favoris sont limités aux fiches publiées et à leur propriétaire. Les consultations sont comptabilisées par membre et les aperçus administrateur des brouillons ne créent pas d’historique.
- Validation : les 12 tests ciblés passent (65 assertions) et la suite complète passe (51 tests, 597 assertions). Pint et `npm run build` réussissent. Vérification navigateur de l’espace membre à 375 px : aucun débordement horizontal.
- À vérifier en recette : intégration de la recherche avec Meilisearch actif. Les cinq fiches de démarrage restent en brouillon jusqu’à la revue éditoriale.

## Étape 8 : Circuit de revue éditoriale (intégration réalisée, décisions en attente)
- Nouvelle file `/comite/fiches` accessible uniquement aux comptes validés du comité et aux administrateurs ; elle sépare les fiches à examiner des fiches publiées avec historique.
- La page de revue présente le contenu éditorial complet, les variantes Python/R, versions testées, codes, sorties observées, explications par blocs et paramètres.
- Le comité peut corriger un brouillon directement, y compris les textes, les versions, les codes, les explications et les paramètres ; plages de lignes, champs requis et confidentialité sont contrôlés. Chaque sauvegarde archive la version précédente et laisse la fiche en brouillon.
- La publication exige un motif et les quatre confirmations éditoriales : exécution/version du code, qualité pédagogique, limites/interprétation et confidentialité des données. Une demande de corrections exige également un motif et maintient la fiche en brouillon.
- Chaque décision enregistre le relecteur (identifiant et nom conservé), la date, le motif, la checklist et un instantané JSON complet du contenu précédent. Les fiches publiées sont consultables en lecture seule.
- Les seeders ne remplacent plus le contenu, les variantes, taxonomies, liens ni associations de glossaire des fiches publiées ou déjà relues ; les brouillons jamais examinés restent réensemençables.
- Validation : 6 tests ciblés passent (70 assertions), et la suite complète passe (57 tests, 667 assertions). Pint et `npm run build` réussissent. Vérification navigateur de la file, du détail et du formulaire d’édition à 375 px : aucun débordement horizontal ; checklist masquée pour une demande de corrections et requise pour une publication.
- Aucune fiche n’a été publiée par automatisme : les cinq fiches attendent la revue et la décision effective du comité.

## Étape 9 : Export, suppression et démo locale
- `/compte/donnees` permet aux comptes connectés, y compris ceux en attente ou suspendus, de télécharger un export JSON de leurs informations et de demander la suppression définitive du compte après confirmation du mot de passe.
- La suppression retire les données privées et les contributions non publiées, anonymise les révisions attribuées au compte et conserve les fiches déjà publiées. La suppression du dernier administrateur est bloquée.
- Vérification ciblée : 4 tests passent (38 assertions), couvrant l’accès privé, la portée de l’export, la suppression/anonymisation, le contrôle du mot de passe et la protection du dernier administrateur.
- Démo de développement lancée sur `http://127.0.0.1:8137`. Vérification navigateur : accueil, espace membre, file du comité, Filament et page données/compte sont accessibles ; connexion admin testée.
- Validation après cette étape : 61 tests passent (705 assertions), Pint et `npm run build` réussissent.

## Étape 10 : Écrans manquants du MVP (reprise du projet, 27/11/2026)
- Reprise par un nouvel agent après lecture du prompt, du cahier des charges, du programme des notions, des maquettes et de ce journal. État de départ vérifié : 61 tests au vert.
- Pages catégorie `/categories` et `/categories/{slug}` : entrées par objectif, étape, outil (et domaine), avec le nombre de fiches publiées ; seules les fiches publiées sont listées. Les trois entrées de l’accueil y mènent désormais. La carte de fiche est devenue un composant réutilisable (`x-fiche-card`) dont les thèmes sont cliquables.
- Navigation membre : Fiches, Catégories, Parcours, Glossaire, Contribuer (et Comité pour les relecteurs), page courante signalée ; repli dans le menu sous 1100 px. Les visiteurs gardent la navigation de présentation.
- Pages d’erreur 403, 404, 419, 429 (recherche, guide et espace membre proposés aux comptes validés ; illustration SVG décrite) et 500/503 autonomes, sans dépendance à la base ni à la session.
- Pages légales publiques : mentions légales, confidentialité, conditions d’utilisation, charte des contributeurs, reliées dans le pied de page. Ce sont des versions de travail : l’identité de l’éditeur, l’hébergeur, le contact et la durée de conservation des demandes refusées restent entre crochets, et un juriste doit valider ces textes.
- Point 9 de la fiche : « Ajouter une variante » (formulaire de contribution pré-ciblé) et « Signaler une erreur » (type, partie concernée, message ; contrôle de confidentialité, 3 signalements ouverts maximum par fiche et par membre, limite de débit). File `/comite/signalements` pour le comité et l’admin : clôture « corrigé » ou « sans suite » avec note obligatoire, historique des 20 derniers. Les signalements figurent dans l’export RGPD et sont supprimés avec le compte. Navigation commune de l’espace du comité.
- Icônes : favicon SVG (bulle connectée, adapté au thème du système), PNG 16, 32, 192 et 512 px générés avec R à partir du même tracé, `site.webmanifest`.
- Validation : 10 nouveaux tests (68 assertions) ; suite complète 71 tests (773 assertions), Pint et `npm run build` réussissent. Pas de vérification navigateur dans cette session (aucun outil de navigateur disponible) : à contrôler en clair/sombre et à 390 px.
## Étape 11 : Corpus de lancement, audit et finitions (27/11/2026)
- **62 fiches** (objectif « environ 60 » du cahier des charges, ordre de la partie 25 du programme), chacune avec une variante Python et une variante R, soit 124 variantes : préparation et EDA (partie 3), statistique descriptive et tests (partie 5), analyse multivariée à la française (partie 6 : ACP interprétée, individus supplémentaires, AFC, ACM, AFDM, CAH, HCPC, LDA), régressions (partie 7), modèles supervisés (partie 9), évaluation (partie 11). Toutes en brouillon : aucune publication automatique.
- **Tout le code est exécuté** : nouvelle commande `php artisan dataforum:verifier-fiches` (options `--lot=`, `--langage=`) qui exécute chaque variante et compare sa sortie à celle affichée. Résultat sur le corpus complet : 124 conformes, 0 écart, 0 erreur. Un contrôle complémentaire a confronté les chiffres cités dans les textes d’interprétation aux sorties réelles.
- Seeder restructuré en lots (`database/seeders/fiches/NN_*.php`) avec charte technique `LISEZMOI.md` pour les futures fiches ; niveau, liens « Et ensuite ? » (183 liens) et taxonomies déclarés par fiche. 21 nouvelles illustrations SVG décrites (histogramme, boîte à moustaches, ROC, dendrogramme, matrice de confusion…).
- Glossaire porté à 82 notions, 45 groupes de synonymes de recherche (NaN, AFC/CA, ACM/MCA, ROC/AUC, « mon modèle overfit »…), 17 étapes de parcours reliées aux fiches.
- Paquets installés localement : Python statsmodels 0.15.0, pingouin 0.7.0, prince 0.23.1, imbalanced-learn 0.14.2 ; R randomForest, gbm, psych, xgboost, lightgbm, nortest, ranger, rcompanion. `effectsize` (R) ne se charge pas (dépendance `insight` absente) : les fiches concernées calculent les tailles d’effet en R de base.
- Écarts assumés et expliqués dans les fiches : plusieurs fiches utilisent des jeux différents en Python et en R (breast_cancer et diabetes n’existent pas en R) ; le test t apparié et la recherche aléatoire d’hyperparamètres sont présentés dans le texte sans code exécuté.
- Fonctions ajoutées : coloration syntaxique Python/R (les couleurs du thème de code n’étaient pas appliquées), raccourcis T / 1 2 3 / C désactivables (WCAG 2.1.4), checklist de parcours imprimable ou copiable, feuille d’impression, recherche et filtre par partie dans la file éditoriale du comité, pagination en français, délai et contact configurables pour les comptes en attente (`DATAFORUM_REVIEW_DELAY_DAYS`, `DATAFORUM_CONTACT_EMAIL`).
- **Corrections trouvées à l’audit** : les polices auto-hébergées n’étaient jamais chargées (URL de fichiers cassées dans le CSS compilé sous Windows) : elles sont désormais servies depuis `public/fonts/dataforum` et préchargées ; 9 icônes Lucide non enregistrées ; double interligne dans les blocs de code ; espaces parasites autour des termes du glossaire ; nom accessible du logo ; bloc de code défilant inaccessible au clavier ; axios inutilisé retiré (JS 77 Ko → 20 Ko).
- **Audit automatique** (Chrome headless, axe WCAG 2.2 AA, thèmes clair et sombre, 1440 et 390 px) sur 20 pages publiques, membre, comité et fiches : 0 anomalie, aucun débordement horizontal. Lighthouse : accessibilité 100, bonnes pratiques 100, SEO 100 ; performance mobile 95 (accueil) et 87 (fiche), ordinateur 66 à 73. La performance ordinateur est limitée par le serveur PHP de démonstration (environ 1 s avant le premier octet, sans OPcache ni compression) ; dans un même processus, une requête prend moins de 10 ms. À mesurer de nouveau sur l’hébergement réel.
- Validation : 71 tests (5 272 assertions), Pint et `npm run build` réussissent.

## Étape 12 : Domaines du comité, recherche vide et administration (27/11/2026)
- **Domaines du comité** (P1) : l’administrateur nomme un membre du comité en choisissant ses domaines (statistique, machine learning, analyse multivariée…) et peut les modifier ensuite. Le contributeur indique le domaine d’une nouvelle fiche (facultatif) ; une variante hérite du domaine de la fiche ciblée. Les files « Contributions » et « Revue éditoriale » présentent d’abord les éléments du domaine du relecteur (badge « Votre domaine », filtre « Mon domaine »). Une fiche publiée depuis une contribution reçoit le domaine choisi.
- **Recherche vide** : « Vouliez-vous dire… » calculé à partir du seul vocabulaire du site (titres publiés, glossaire, synonymes ; aucun service externe) : « randon forest » → Random Forest, « xgbost » → XGBoost, « regresion lineaire » → régression linéaire. Fiches récemment vérifiées proposées, liens vers le guide et les catégories, et « Proposer la fiche » qui préremplit le titre du formulaire de contribution.
- **Administration Filament** : taxonomie (création, renommage, suppression, nombre de fiches), fiches et mise en avant (6 au maximum, réservée aux fiches publiées ; la publication reste au comité), signalements (vue d’ensemble, traitement côté comité) et **journal d’activité** en lecture seule : validation, refus, suspension et réactivation de comptes, nomination, retrait et domaines du comité, décisions sur les contributions et les fiches, modifications éditoriales, mises en avant, clôture des signalements, avec l’auteur, la date et le motif.
- Espace membre : grande barre de recherche, fiches à la une et fiches récemment vérifiées ; un seul bouton principal en dégradé.
- **Incident corrigé** : une commande d’édition en ligne a vidé `CommitteeFicheReviewController.php` (projet hors git, aucune sauvegarde disponible). Le contrôleur a été reconstruit à partir des vues, des tests et des parties déjà lues ; les 6 tests de revue éditoriale passent (72 assertions). Les libellés des messages peuvent différer légèrement de l’original. Une archive du code source a été prise ensuite, et les modifications se font désormais uniquement avec l’éditeur. **Recommandation : initialiser un dépôt git.**
- Validation : 9 nouveaux tests ; suite complète 80 tests (5 323 assertions), Pint et `npm run build` réussissent. Audit axe : 0 anomalie sur l’espace membre, la recherche vide, la file des contributions et le formulaire de contribution, en clair et sombre, ordinateur et mobile.
- Non fait : la validation réelle de Meilisearch (tolérance aux fautes, synonymes, moins de 100 ms). Le téléchargement et l’exécution du binaire Meilisearch ont été refusés par la protection automatique de l’environnement ; à faire avec l’accord de l’utilisateur ou sur le serveur de recette.

## Environnement et blocages connus
- Environnement disponible : PHP 8.2.12, Composer 2.9.3, Node 24.13.0, npm 11.6.2.
- Laravel installé : 12.74.0. Compilation Vite et `php artisan test` fonctionnent.
- Dépendances d’authentification/admin : Fortify 1.44, Spatie Permission 6.25 et Filament 4.17 ; les extensions PHP `intl` et `zip` nécessaires à Filament ont été activées dans XAMPP avec l’accord de l’utilisateur.
- La base locale SQLite est migrée et seedée : cinq fiches brouillon, un administrateur de test et les données de glossaire/parcours. Les tests fonctionnels utilisent SQLite en mémoire.
- Meilisearch n’est pas présent dans l’environnement local ; son installation et ses paramètres sont documentés dans le README.
- L’environnement détecté fournit MariaDB 10.4.32, pas MySQL 8. Une base MySQL 8 ou PostgreSQL conforme reste à configurer avant la recette des migrations.
- Démo lancée sur `http://127.0.0.1:8137`, liée à l'interface locale uniquement ; Scout utilise `collection` et les files sont synchrones pour ce lancement. Les e-mails locaux restent dans les journaux.
- Accès de test local : `admin@dataforum.test` / `password` (compte de développement uniquement).
- Le lancement local et les principaux parcours ont été vérifiés dans le navigateur. L’URL `127.0.0.1` fonctionne uniquement sur cet ordinateur ; ce n’est pas un déploiement public.
- Accès de test local : `admin@dataforum.test` / `password` (compte de développement uniquement).
- Restant avant une véritable mise en production : faire relire et décider la publication des 62 fiches par le comité (aucune publication automatique), compléter les pages légales et les faire valider par un juriste, installer/configurer Meilisearch et un transport SMTP réel, choisir MySQL 8 ou PostgreSQL, puis mesurer Lighthouse sur l’hébergement réel (OPcache, compression, `php artisan optimize`). L’audit axe automatique est fait. PHP 8.3+ est la cible initiale du cahier des charges ; le développement actuel reste sur PHP 8.2 selon la décision antérieure.

## Étape 13 : Contenu de référence publié, base MySQL et préparation du test utilisateur (01/12/2026)

Décision de l'utilisateur : les fiches, codes et explications fournis avec la plateforme constituent le **contenu de référence** et sont publiés d'office. Le comité ne valide que les **propositions futures des membres** (nouvelles fiches, variantes), ainsi que les signalements.

Fait :
- `FichesSeeder` publie les 62 fiches à l'installation (`status = publie`, `reviewed_at` renseigné). Les fiches déjà publiées ou retouchées par le comité ne sont toujours pas écrasées par un nouvel ensemencement. `GlossarySeeder` relie désormais les termes au contenu de référence publié (seules les fiches ayant des révisions du comité gardent leurs liens).
- Base **MySQL/MariaDB** locale (XAMPP, MariaDB 10.4) : base `dataforum` en utf8mb4, `.env` en `DB_CONNECTION=mariadb`. Quatre colonnes `timestamp` obligatoires sans valeur par défaut (refusées par MariaDB) passent en `dateTime` : `soumissions.privacy_confirmed_at`, `soumissions.submitted_at`, `reading_histories.last_read_at`, `fiche_revisions.reviewed_at`.
- `.env` local : `QUEUE_CONNECTION=sync`, `SCOUT_DRIVER=collection` (en attendant Meilisearch), `APP_URL=http://127.0.0.1:8000`.
- `DemoAccountsSeeder` (local uniquement, jamais en production ni pendant les tests) : `membre@`, `comite@` (domaines statistique et ML), `attente@` (inscription à valider), mot de passe `password`.
- `demarrer-local.bat` : lancement en double-clic sur le port 8000.
- `GUIDE_DE_TEST.md` : comptes, scénarios pas à pas (membre, contribution puis validation, signalement, administration, inscription), remise à zéro.
- **Anomalie trouvée par le scénario de bout en bout et corrigée** : une variante validée par le comité était enregistrée avec le langage `R`/`Python` (au lieu de `r`/`python`) et n'apparaissait jamais sur la fiche, qui n'affichait qu'une variante par langage. Le langage est maintenant normalisé à la publication ; la fiche montre un onglet par langage et, s'il existe plusieurs variantes, un sélecteur « N variantes R » (Référence / Contribution 1…) via `?variante=slug`. Le libellé vide « Versions cibles : » est masqué.
- Tests : aides `markAsDraft()` / `markAllAsDraft()` dans `tests/TestCase.php` pour continuer à tester le circuit de revue des brouillons ; nouveau test `CommunityVariantDisplayTest`.

Comment tester : suivre `GUIDE_DE_TEST.md`.

Vérifications : 81 tests réussis (5 395 assertions), Pint OK, `npm run build` OK, scénario navigateur de bout en bout réussi (membre propose une variante → comité valide → variante visible), axe 0 anomalie sur l'espace membre, le catalogue, une fiche et la file du comité (clair/sombre, bureau/mobile). Base réinitialisée ensuite pour que l'utilisateur parte d'un état propre.

Reste : retours du test utilisateur ; pages légales ; Meilisearch, SMTP et hébergement ; mise sous git recommandée.

## Étape 14 : Tableau de bord de l'administrateur (01/12/2026)

Demande de l'utilisateur : un tableau de bord avec les indicateurs d'utilisation, des graphiques et des notifications.

Fait (Filament 4, `app/Filament/Widgets`, réservé au rôle admin) :
- **À traiter** (`PendingTasksOverview`, rafraîchi toutes les 30 s) : inscriptions à valider, variantes à analyser, nouvelles fiches proposées, signalements ouverts ; chaque carte mène à la liste concernée (filtre « en attente » pré-appliqué pour les comptes).
- **Utilisation du site** (`PlatformOverview`) : comptes (et validés, avec courbe des inscriptions sur 8 semaines), membres du comité (lien vers la gestion des droits), fiches publiées et contributions publiées, catégories, consultations et lecteurs actifs sur 30 jours, favoris.
- **Graphiques** (Chart.js fourni par Filament, couleurs pleines de la charte, sans dégradé) : fiches publiées par catégorie (barres, filtre objectif / étape / outil / domaine), activité par semaine (inscriptions, propositions, signalements ; 4, 12 ou 26 semaines), comptes (état, profil, rôle), contributions et signalements (par état ou type).
- **Tableaux** : fiches les plus consultées (consultations, favoris) et dernières décisions du journal.
- **Notifications** dans la cloche du panneau (`databaseNotifications`, rafraîchies toutes les 30 s) via `App\Services\AdminAlerts` : nouvelle inscription (`CreateNewUser`), nouvelle variante ou fiche proposée (`ContributionController`), erreur signalée (`FicheReportController`). Chaque notification a un bouton qui ouvre l'élément et la marque comme lue.
- Menu : « Tableau de bord », « Propositions à relire » (compteur) et « Retour au site ». La gestion des membres et des droits du comité reste dans « Comptes et comité ».
- Relations `Fiche::readingHistories()` et `Fiche::favoritedBy()`.
- `DemoAccountsSeeder` : 8 comptes « Membre démo » fictifs, consultations, favoris, une variante en attente, un signalement et leurs notifications (local uniquement).

Vérifications : 84 tests réussis (nouveau `AdminDashboardTest` : rendu de tous les widgets et filtres, accès refusé au comité, notifications créées pour inscription, proposition et signalement), Pint OK, captures clair/sombre contrôlées.

## Étape 15 : Programme complété, projets complets, parcours depuis le CSV et rendu sans tics d'IA (01/12/2026)

Demandes de l'utilisateur : supprimer les marques de texte généré (tirets longs), couvrir davantage le programme des notions, faire commencer les parcours par le chargement du CSV et son affichage, ajouter une partie Projets avec des cas réalisés de bout en bout, relire et améliorer l'ensemble.

Fait :
- **Typographie** : plus aucun tiret long ni moyen dans le site, les fiches, les notifications et les documents (titres « Random Forest (forêt aléatoire) », « ACP : analyse… », parties « Partie 9 : … », onglets « … | Data Forum »). Les recherches « Vouliez-vous dire » découpent désormais les titres sur « : » et les parenthèses. La charte interdit ces tirets et les formules creuses.
- **Programme** : 51 nouvelles fiches (113 au total), toutes exécutées en Python et en R :
  - lot 05, langages et données : charger un CSV, bases de Python et R, fonctions, manipuler, agréger, joindre, restructurer, dates et texte, exporter un modèle ;
  - lot 15, visualisation (8 fiches avec graphiques réels) ;
  - lot 25, mathématiques et probabilités, dont la fiche centrale « Quel test choisir ? » ;
  - lot 45, toute la partie séries temporelles (7 fiches) ;
  - lot 55, compléments de machine learning (principes, comparaison, Extra Trees, AdaBoost, vote et stacking, MLP, logistique multinomiale et ordinale) ;
  - lot 56, non supervisé (DBSCAN, évaluer un clustering, anomalies, analyse factorielle exploratoire, MDS, AFM) ;
  - lot 65, diagnostic et rédaction (fuite de données, calibration, surapprentissage, score trop beau, résidus non normaux, rédiger ses résultats).
- **Jeux de données** : 7 CSV dans `public/datasets` (iris, titanic, decathlon, logements_californie, cancer_sein, passagers_aeriens, ventes_magasins au format français), page `/jeux-de-donnees`, lien de téléchargement automatique sur chaque fiche qui lit un CSV. `App\Support\CodeRunner` les copie à côté des scripts lors de la vérification.
- **Graphiques réels** : une variante peut déclarer `figure` et `figure_alt` ; le vérificateur exécute le code et copie l'image dans `public/figures/fiches/`. 38 variantes en ont un (colonnes `variantes.figure_path`, `figure_alt`).
- **Projets** (`/projets`, tables `projets` et `projet_etapes`, `ProjetsSeeder`, commande `dataforum:verifier-projets`) : 4 projets de 11 à 12 étapes, chaque langage exécuté d'un seul tenant comme un notebook, bascule Python/R, copie par étape, script complet téléchargeable, liens vers les fiches. Prix des logements en Californie (régression), aide au diagnostic du cancer du sein (classification, seuil choisi sans regarder le test), profils des décathloniens (ACP puis CAH), prévision du trafic aérien (SARIMA, MAPE 2,9 %).
- **Parcours** : les 4 parcours existants commencent maintenant par charger le CSV, l'afficher et le décrire, typer les variables, contrôler la qualité et faire les premiers graphiques ; 2 nouveaux parcours du programme (Prévoir dans le temps, Comparer des groupes) ; chaque parcours renvoie vers le projet correspondant.
- **Recherche** : les projets apparaissent dans la recherche et les suggestions. Glossaire : 26 notions de plus (108) ; 21 groupes de synonymes de plus.
- **Accueil et navigation** : lien « Projets » dans le menu, section « Du fichier CSV à la conclusion » sur l'accueil, boutons Projets et Jeux de données dans l'espace membre, cartes des deux nouveaux parcours.
- **Corrections** : coloration syntaxique sur tous les blocs de code ; ligatures désactivées dans le code (`<-` et `>=` s'affichaient comme des flèches) ; sorties larges atteignables au clavier ; colonne `figure_alt` en texte (MariaDB refusait les descriptions longues) ; une plage de lignes et un chiffre incohérent corrigés dans deux fiches.

Comment tester : `GUIDE_DE_TEST.md`, scénario A (fiches, projets, jeux de données, nouveaux parcours).

Vérifications : `dataforum:verifier-fiches` 226 variantes conformes, 0 écart ; `dataforum:verifier-projets` 92 étapes conformes, 0 écart ; 90 tests réussis (9 685 assertions), Pint OK, build OK ; axe : 0 anomalie sur les projets, les jeux de données, les nouvelles fiches, la recherche et l'accueil (clair et sombre, bureau et mobile) ; aucun lien vers une fiche inexistante.

Reste : environ 250 notions du programme (deep learning, NLP, LLM, big data, MLOps, SQL, Java, web scraping…), qui demandent des outils non installés sur la machine de vérification (PyTorch, Spark, bases SQL…) ; pages légales ; hébergement.

## Étape 16 : Couverture complète du programme, code « à tester » (02 et 03/12/2026)

Décision de l'utilisateur : rédiger toutes les notions restantes du programme **sans exécuter le code**, mais en l'expliquant entièrement.

Fait :
- **220 nouvelles fiches** (333 au total), lots 70 à 94 : outils de travail et langages, SQL, bases de données avancées, compléments de visualisation, de statistique et d'analyse multivariée, économétrie et séries avancées, suite du ML supervisé, clustering et interprétabilité (SHAP, LIME), deep learning et vision, NLP, IA générative et LLM locaux, big data (Spark, DuckDB, Kafka…), MLOps, méthodes avancées (bayésien, causal, survie, spatial…), éthique et qualité, algorithmique (Python et Java), Java et MapReduce, optimisation, web scraping, text mining, réseaux de neurones sur graphes.
- **Transparence** : colonnes `variantes.executed` et `fiches.code_executed`. Une fiche au code non exécuté affiche le badge « Code non exécuté : à tester », un encadré qui invite à tester et à signaler une erreur, et « Code à tester » dans les listes ; elle n'est jamais marquée « Vérifiée ». Aucune sortie n'est inventée : le test `FicheContentTest` interdit `sample_output` et `tested_versions` sur ces variantes, et `result_reading` décrit ce qu'on doit s'attendre à voir.
- **Langages** : SQL, Java, Bash et Dockerfile en plus de Python et R (`Variante::LANGUAGES`), avec coloration syntaxique et onglets sous forme de liens (seuls Python et R sont des préférences enregistrées).
- `dataforum:verifier-fiches` ignore les variantes non exécutées et les compte à part.
- Charte : section « Fiches au code non exécuté » dans `database/seeders/fiches/LISEZMOI.md` ; taxonomies des nouveaux domaines dans `03_taxonomies_phase3.php` et dans les lots.

Vérifications : 333 fiches, 616 variantes, 1 022 liens, aucun slug en double, aucun lien orphelin, aucun tiret long ; 91 tests réussis (27 600 assertions) ; axe : 0 anomalie sur des fiches SQL, Java, GNN, Docker, le catalogue et les catégories.

À savoir : les 220 fiches « à tester » ciblent des versions récentes de bibliothèques non installées ici ; certaines API peuvent avoir changé (les agents ont listé les plus incertaines : semopy, samplics, scikit-fda, TRL, Airflow 3…). Quelques textes donnent des ordres de grandeur attendus tirés de la littérature, présentés comme tels. Il est conseillé de faire exécuter ces fiches par le comité ou les membres, puis de passer `executed` à true avec la vraie sortie.
