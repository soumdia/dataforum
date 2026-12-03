# Data Forum

Plateforme de fiches de data science en français, avec comptes validés et espace d’administration.

## Prérequis

- PHP 8.2 ou supérieur avec les extensions `intl`, `zip`, `mbstring`, `openssl`, `fileinfo` et `pdo_mysql` (MySQL) ou `pdo_pgsql` (PostgreSQL).
- Composer 2.
- Node.js et npm.
- Meilisearch 1.x pour la recherche.
- MySQL 8 ou PostgreSQL pour l’environnement applicatif. Les tests utilisent SQLite en mémoire.

Le projet a été développé avec PHP 8.2.12 et Laravel 12. Si `intl` ou `zip` est désactivée dans XAMPP, activez les extensions correspondantes dans `php.ini`, puis vérifiez leur chargement avec `php -m`.

## Installation locale

Depuis la racine du projet :

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
npm install
```

Configurez ensuite la connexion MySQL dans `.env` (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), créez la base, puis lancez :

Configurez et démarrez Meilisearch 1.x avant les commandes Scout ; renseignez dans `.env` `SCOUT_DRIVER=meilisearch`, `MEILISEARCH_HOST=http://127.0.0.1:7700` et `MEILISEARCH_KEY` avec la clé maître configurée sur le serveur.

```powershell
php artisan migrate --seed
php artisan scout:sync-index-settings
php artisan scout:import "App\Models\Fiche"
npm run build
php artisan serve
```

### Démo locale sans Meilisearch

Pour lancer une démonstration sur SQLite sans installer Meilisearch, utilisez Scout `collection` (recherche locale sans tolérance aux fautes) et une file synchrone. Dans PowerShell :

```powershell
$env:SCOUT_DRIVER = 'collection'
$env:QUEUE_CONNECTION = 'sync'
php artisan migrate --seed
npm run build
php artisan serve --host 127.0.0.1 --port 8137
```

Le serveur est alors accessible uniquement depuis cet ordinateur. En local, les e-mails sont consignés dans `storage/logs/laravel.log`.

La recherche utilise Laravel Scout et Meilisearch. Les synonymes sont gérés dans `/admin` et les fiches en brouillon ne sont jamais indexées. Les modifications d’une variante d’une fiche publiée mettent l’index à jour ; relancez `php artisan scout:import "App\Models\Fiche"` après les modifications en lot ou une première configuration.

La configuration locale utilise les fichiers pour les sessions et le cache, et écrit les e-mails dans `storage/logs/laravel.log`. En développement local, le seeder crée un administrateur de test :

- E-mail : `admin@dataforum.test`
- Mot de passe : `password`

Ces identifiants sont réservés au développement et ne sont jamais créés par défaut en production. Pour créer le premier administrateur dans un environnement de déploiement, configurez `DATAFORUM_ADMIN_NAME`, `DATAFORUM_ADMIN_EMAIL` et `DATAFORUM_ADMIN_PASSWORD` avant d’exécuter `php artisan db:seed`. Ne réutilisez pas de mot de passe de développement.

L’administration se trouve sur `/admin`. Elle permet de consulter les demandes, valider ou refuser les comptes (motif obligatoire), suspendre/réactiver l’accès et nommer/retirer les membres du comité.

## Authentification et accès

- `/inscription` : crée un compte en attente et demande une vérification d’adresse e-mail.
- `/connexion` : connexion des comptes, y compris ceux en attente.
- `/compte/statut` : statut de validation, motif de refus ou suspension.
- `/espace-membre` : réservé aux comptes validés dont l’adresse e-mail est vérifiée.
- `/fiches` et `/fiches/{slug}` : catalogue et détails réservés aux membres validés ; l’administrateur et le comité peuvent prévisualiser les brouillons.
- `/recherche` : recherche tolérante aux fautes, synonymes et filtres ; les suggestions sont disponibles après deux caractères.
- `/categories` : fiches publiées classées par objectif, étape du projet, outil et domaine.
- `/comite/signalements` : erreurs signalées par les membres depuis les fiches publiées ; clôture avec note obligatoire, réservée au comité et à l’administrateur.
- Pages publiques : `/mentions-legales`, `/confidentialite`, `/conditions-utilisation`, `/charte-contributeurs` (versions de travail à faire valider par un juriste).
- `/glossaire` : définitions et synonymes recherchables, reliés aux fiches publiées. Les notions sont annotées dans les fiches et les résultats de recherche regroupent fiches, parcours et glossaire.
- L’espace membre présente les fiches favorites, l’historique des consultations et les progressions de parcours. Les favoris et l’historique sont privés par compte ; l’historique peut être effacé.
- `/compte/donnees` : chaque compte peut télécharger un export JSON de son profil, de son activité et de ses contributions, ou demander sa suppression après confirmation du mot de passe. Les fiches publiées sont conservées sans attribution au compte supprimé ; le dernier administrateur ne peut pas supprimer son compte.
- `/parcours` : guide méthodologique réservé aux membres validés ; trois réponses donnent un parcours personnalisé parmi classification, régression, clustering et détection d’anomalies. Les étapes cochées sont sauvegardées par compte.
- `/contribuer` : formulaire guidé pour proposer une fiche ou une variante Python/R d’une fiche publiée. Le titre recherche les fiches proches dans Meilisearch ; les brouillons restent privés. Une confirmation de confidentialité et un contrôle serveur des clés, mots de passe, jetons, e-mails, IP et chemins locaux sont requis.
- `/mes-contributions` : suivi privé des soumissions et retours ; l’auteur peut modifier puis renvoyer une proposition qui demande des corrections.
- `/comite/soumissions` : file de revue réservée aux comptes validés du comité et aux administrateurs. La validation publie la fiche ou ajoute la variante ; refus et demandes de correction exigent un commentaire. L’auteur ne peut pas valider sa propre soumission.
- `/comite/fiches` : revue éditoriale des fiches de démarrage, avec variantes, versions et contenus à contrôler. Le comité peut modifier les brouillons, code, explications et paramètres ; chaque modification archive l’ancienne version. La publication exige une checklist complète et un motif ; les demandes de correction ne publient pas la fiche.
- Le thème, la langue de code et le niveau d’explication sont enregistrés dans les préférences du compte ; le thème est aussi mémorisé dans le navigateur.

Les autorisations sont gérées par `spatie/laravel-permission`. Les rôles `admin`, `comite` et `membre` sont installés avec le seeder. Les e-mails de vérification, d’acceptation, de refus, de suspension et de revue des contributions sont envoyés via le transport configuré dans Laravel ; les notifications de contribution sont aussi conservées en base.

## Contenu de référence

`php artisan migrate --seed` crée les tables (fiches, variantes, explications de blocs, paramètres, taxonomies, parcours, progressions, projets, soumissions, revues, révisions, notifications, glossaire, favoris, historique de lecture) et charge le contenu de référence, publié d’office :

- **333 fiches** en français couvrant les 24 parties du programme :
  - **113 fiches au code exécuté et vérifié** (une variante Python et une variante R, sortie réelle, 38 graphiques produits par le code) ;
  - **220 fiches au code « à tester »** (`executed => false`) pour les notions qui demandent des outils absents de la machine de vérification : SQL et bases de données, Java et MapReduce, deep learning, NLP, LLM locaux, big data, MLOps, méthodes avancées, éthique, algorithmique, optimisation, web scraping, text mining, réseaux de neurones sur graphes. Leur code est rédigé et expliqué ligne à ligne, sans sortie inventée ; le site les signale par « Code non exécuté : à tester ».
- **4 projets complets** (`/projets`), du fichier CSV à la conclusion, en Python et en R : prix des logements en Californie (régression), aide au diagnostic du cancer du sein (classification), profils des décathloniens (ACP et classification), prévision du trafic aérien (séries temporelles).
- **7 jeux de données CSV** téléchargeables (`public/datasets`, page `/jeux-de-donnees`), réutilisés par les fiches et les projets.
- **6 parcours** qui commencent tous par le chargement et la description du fichier, un glossaire de 108 notions et des synonymes de recherche.

Seules les propositions des membres passent par le comité. La commande `php artisan db:seed` préserve les fiches publiées ou ayant un historique de revue au lieu d’écraser leur contenu ; pour recharger le contenu de référence en local, utilisez `php artisan migrate:fresh --seed`.

## Vérifier le code des fiches et des projets

Tout code publié doit avoir été exécuté. Indiquez les interpréteurs dans `.env` (`DATAFORUM_PYTHON`, `DATAFORUM_RSCRIPT`), puis :

```powershell
php artisan dataforum:verifier-fiches            # tout le corpus (une vingtaine de minutes)
php artisan dataforum:verifier-fiches --lot=45_  # un seul lot
php artisan dataforum:verifier-fiches acp --langage=r
php artisan dataforum:verifier-projets           # les 4 projets, chaque langage d’un seul tenant
```

Les commandes copient les CSV de `public/datasets` à côté des scripts, exécutent chaque variante, comparent la sortie à celle publiée et régénèrent les graphiques dans `public/figures/`. Chartes de rédaction : `database/seeders/fiches/LISEZMOI.md` et `database/seeders/projets/LISEZMOI.md`.

Paquets nécessaires : Python 3.13 avec NumPy, pandas, scikit-learn, SciPy, statsmodels, matplotlib, seaborn, joblib, pingouin, prince, imbalanced-learn, xgboost et lightgbm ; R 4.5 avec readr, dplyr, tidyr, ggplot2, lubridate, stringr, forecast, tseries, FactoMineR, factoextra, randomForest, ranger, rpart, gbm, xgboost, lightgbm, caret, nnet, car, MASS, mice, recipes, rsample, yardstick, pROC, e1071, class, cluster, dbscan, psych, GPArotation, glmnet, ipred, lmtest, nortest et boot.

## Mise en production

- Activez OPcache et la compression HTTP (gzip ou brotli). Pour Apache, `public/.htaccess` compresse les réponses texte et met en cache long les fichiers versionnés (`/build/assets`, `/fonts/dataforum`).
- Après chaque déploiement : `php artisan optimize` puis `php artisan filament:optimize`.
- Renseignez `DATAFORUM_REVIEW_DELAY_DAYS` et `DATAFORUM_CONTACT_EMAIL` pour informer les comptes en attente.
- Les polices sont auto-hébergées dans `public/fonts/dataforum` : aucun appel à un service externe.

Le code soumis n’est pas exécuté automatiquement. Le comité doit vérifier sa validité et son caractère pédagogique avant de le publier. Si Meilisearch est indisponible, la vérification des doublons l’indique à l’écran ; la plateforme ne remplace pas silencieusement cette recherche par un résultat incomplet.

## Vérification

```powershell
php artisan test
npm run build
```

Les tests utilisent une base SQLite en mémoire et ne nécessitent pas de serveur MySQL.

## État du projet

Consultez [PROGRESSION.md](PROGRESSION.md) pour les décisions, l’avancement des étapes et les points restant à préciser. Le circuit éditorial est prêt ; les cinq fiches de démarrage attendent une décision réelle du comité avant publication.
