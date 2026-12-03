@extends('layouts.app')

@section('title', 'Data Forum')
@section('description', 'Des codes expliqués en français et une méthodologie pas à pas pour la data science, le big data et l’IA.')

@section('content')
    <section class="container hero" aria-labelledby="hero-title">
        <div>
            <p class="eyebrow">Codes expliqués · Méthodologie · 100 % local</p>
            <h1 id="hero-title">Trouvez le code.<br>Comprenez chaque ligne.</h1>
            <p class="hero-copy">
                Des codes expliqués en français et une méthodologie pas à pas pour la data science,
                le big data et l’IA. Rien à envoyer : les données de votre entreprise restent chez vous.
            </p>
            <div class="hero-actions">
                <a class="button button-primary" href="#methodologie">Lancer le guide <i data-lucide="arrow-right" aria-hidden="true"></i></a>
                <a class="button button-secondary" href="#explorer">Explorer les fiches</a>
            </div>
        </div>

        <aside class="hero-demo" aria-label="Principe de Data Forum : les données restent sur votre poste">
            <div class="demo-bar"><span>Votre espace de travail</span><span>100 % local</span></div>
            <div class="privacy-flow">
                <div class="privacy-node">
                    <span class="topic-icon"><i data-lucide="database" aria-hidden="true"></i></span>
                    <strong>Vos données</strong>
                    <span>restent chez vous</span>
                </div>
                <i class="flow-arrow" data-lucide="arrow-right" aria-hidden="true"></i>
                <div class="privacy-node">
                    <span class="topic-icon"><i data-lucide="book-open" aria-hidden="true"></i></span>
                    <strong>Code expliqué</strong>
                    <span>en français</span>
                </div>
                <i class="flow-arrow" data-lucide="arrow-right" aria-hidden="true"></i>
                <div class="privacy-node">
                    <span class="topic-icon"><i data-lucide="code-2" aria-hidden="true"></i></span>
                    <strong>Vous exécutez</strong>
                    <span>sur votre machine</span>
                </div>
            </div>
            <div class="demo-explanation">
                <i data-lucide="check" aria-hidden="true"></i>
                <span>Consultez les explications, puis adaptez et exécutez le code dans votre propre environnement.</span>
            </div>
        </aside>
    </section>

    <section class="section section-bordered" id="methodologie" aria-labelledby="guide-title">
        <div class="container guide-panel">
            <div class="guide-copy">
                <p class="eyebrow">Méthodologie guidée</p>
                <h2 id="guide-title">J’ai un dataset.<br>Qu’est-ce que je fais ?</h2>
                <p>Répondez à trois questions et obtenez un parcours clair, avec les fiches à suivre à chaque étape.</p>
                <a class="button button-primary" href="{{ route('parcours.index') }}">Lancer le guide <i data-lucide="arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="guide-steps" aria-label="Étapes du parcours">
                <div class="guide-step"><span class="guide-step-number">01</span><span>Explorer</span></div>
                <div class="guide-step"><span class="guide-step-number">02</span><span>Nettoyer</span></div>
                <div class="guide-step"><span class="guide-step-number">03</span><span>Modéliser</span></div>
                <div class="guide-step"><span class="guide-step-number">04</span><span>Évaluer</span></div>
            </div>
        </div>
    </section>

    <section class="container section" id="explorer" aria-labelledby="explorer-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Trois façons de commencer</p>
                <h2 id="explorer-title">Choisissez votre point de départ</h2>
            </div>
        </div>
        <div class="card-grid">
            <a class="topic-card" href="{{ route('categories.index') }}#objectif">
                <span class="topic-icon"><i data-lucide="bar-chart-3" aria-hidden="true"></i></span>
                <h3>Par objectif</h3>
                <p>Classification, régression, clustering ou détection d’anomalies.</p>
            </a>
            <a class="topic-card" href="{{ route('categories.index') }}#etape">
                <span class="topic-icon"><i data-lucide="git-branch" aria-hidden="true"></i></span>
                <h3>Par étape du projet</h3>
                <p>Explorer, préparer, entraîner, évaluer et déployer.</p>
            </a>
            <a class="topic-card" href="{{ route('categories.index') }}#outil">
                <span class="topic-icon"><i data-lucide="code-2" aria-hidden="true"></i></span>
                <h3>Par outil</h3>
                <p>Python, R, SQL, pandas, scikit-learn et PySpark.</p>
            </a>
        </div>
    </section>

    <section class="container section section-bordered" id="fiches" aria-labelledby="fiches-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Des fiches pensées pour apprendre</p>
                <h2 id="fiches-title">Comprendre, puis adapter</h2>
                <p>Chaque fiche est structurée pour accompagner les débutants sans ralentir les profils expérimentés.</p>
            </div>
        </div>
        <div class="card-grid">
            <article class="fiche-card">
                <div class="fiche-card-top">
                    <span class="fiche-category">Explications</span>
                    <span class="topic-icon"><i data-lucide="book-open" aria-hidden="true"></i></span>
                </div>
                <h3>Une méthode à la fois</h3>
                <p>Un principe expliqué simplement, avec les contextes où une méthode est utile ou à éviter.</p>
                <div class="fiche-card-bottom"><x-ui.badge>Pas à pas</x-ui.badge></div>
            </article>
            <article class="fiche-card">
                <div class="fiche-card-top"><span class="fiche-category">Code</span><span class="topic-icon"><i data-lucide="code-2" aria-hidden="true"></i></span></div>
                <h3>Des variantes comparables</h3>
                <p>Retrouvez les implémentations adaptées au sujet, accompagnées de commentaires en français.</p>
                <div class="fiche-card-bottom"><x-ui.badge>Python · R</x-ui.badge></div>
            </article>
            <article class="fiche-card">
                <div class="fiche-card-top"><span class="fiche-category">Relecture</span><span class="topic-icon"><i data-lucide="check" aria-hidden="true"></i></span></div>
                <h3>Un contenu relu</h3>
                <p>Les contributions sont examinées avant publication pour aider à préserver leur qualité.</p>
                <div class="fiche-card-bottom"><x-ui.badge variant="success">Vérifié après relecture</x-ui.badge></div>
            </article>
        </div>
    </section>

    <section class="container section section-bordered" id="parcours" aria-labelledby="parcours-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Un accompagnement étape par étape</p>
                <h2 id="parcours-title">Avancez sans rester bloqué</h2>
                <p>Chaque parcours relie les décisions du projet aux fiches qui les expliquent.</p>
            </div>
        </div>
        <div class="card-grid">
            <a class="topic-card" href="{{ route('parcours.index', ['objectif' => 'classification']) }}"><span class="topic-icon"><i data-lucide="bar-chart-3" aria-hidden="true"></i></span><h3>Prédire une catégorie</h3><p>Choisir une méthode de classification et évaluer les erreurs par classe.</p></a>
            <a class="topic-card" href="{{ route('parcours.index', ['objectif' => 'regression']) }}"><span class="topic-icon"><i data-lucide="database" aria-hidden="true"></i></span><h3>Prédire une valeur</h3><p>Comparer des modèles de régression et mesurer leurs erreurs.</p></a>
            <a class="topic-card" href="{{ route('parcours.index', ['objectif' => 'clustering']) }}"><span class="topic-icon"><i data-lucide="git-branch" aria-hidden="true"></i></span><h3>Découvrir des groupes</h3><p>Explorer les ressemblances sans variable cible connue.</p></a>
            <a class="topic-card" href="{{ route('parcours.index', ['objectif' => 'anomaly']) }}"><span class="topic-icon"><i data-lucide="alert-triangle" aria-hidden="true"></i></span><h3>Repérer des anomalies</h3><p>Prioriser les observations atypiques pour une revue adaptée.</p></a>
            <a class="topic-card" href="{{ route('parcours.index', ['objectif' => 'prevision']) }}"><span class="topic-icon"><i data-lucide="layers" aria-hidden="true"></i></span><h3>Prévoir dans le temps</h3><p>Décomposer une série datée, la modéliser et valider la prévision dans le temps.</p></a>
            <a class="topic-card" href="{{ route('parcours.index', ['objectif' => 'comparaison']) }}"><span class="topic-icon"><i data-lucide="target" aria-hidden="true"></i></span><h3>Comparer des groupes</h3><p>Choisir le bon test, vérifier ses hypothèses et mesurer l’ampleur de l’écart.</p></a>
        </div>
    </section>

    <section class="container section section-bordered" id="projets" aria-labelledby="projets-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Des projets de bout en bout</p>
                <h2 id="projets-title">Du fichier CSV à la conclusion</h2>
                <p>Des projets complets montrent toute la démarche sur de vraies données : chargement, exploration, préparation, modèles, évaluation et interprétation. Chaque étape est codée en Python et en R, exécutée, et reliée aux fiches qui l’expliquent.</p>
            </div>
        </div>
        <div class="card-grid">
            <article class="fiche-card">
                <div class="fiche-card-top"><span class="fiche-category">Régression</span><span class="topic-icon"><i data-lucide="folder-kanban" aria-hidden="true"></i></span></div>
                <h3>Prédire le prix des logements</h3>
                <p>Vingt mille quartiers californiens, des valeurs plafonnées à repérer, une régression linéaire puis une forêt aléatoire.</p>
            </article>
            <article class="fiche-card">
                <div class="fiche-card-top"><span class="fiche-category">Classification</span><span class="topic-icon"><i data-lucide="folder-kanban" aria-hidden="true"></i></span></div>
                <h3>Aider un diagnostic médical</h3>
                <p>Comparer deux modèles, lire la courbe ROC et choisir un seuil qui ne laisse passer aucune tumeur maligne évitable.</p>
            </article>
            <article class="fiche-card">
                <div class="fiche-card-top"><span class="fiche-category">Données</span><span class="topic-icon"><i data-lucide="download" aria-hidden="true"></i></span></div>
                <h3>Les fichiers à télécharger</h3>
                <p>Les mêmes jeux de données reviennent d’une fiche à l’autre : téléchargez le CSV et refaites chaque exemple chez vous.</p>
            </article>
        </div>
    </section>

    <section class="container section section-bordered" id="glossaire" aria-labelledby="glossaire-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Des mots techniques expliqués</p>
                <h2 id="glossaire-title">Un glossaire relié aux fiches</h2>
                <p>Les définitions accompagnent les notions pour vous aider à garder le fil de votre lecture.</p>
                @auth
                    <a class="button button-secondary" href="{{ route('glossary.index') }}">Explorer le glossaire</a>
                @else
                    <a class="button button-secondary" href="{{ route('login') }}">Se connecter pour explorer le glossaire</a>
                @endauth
            </div>
        </div>
    </section>

    <section class="section section-bordered" id="confidentialite" aria-labelledby="privacy-title">
        <div class="container section-heading">
            <div>
                <p class="eyebrow">Un espace de travail privé</p>
                <h2 id="privacy-title">Vos données restent chez vous.</h2>
                <p class="section-intro">Data Forum explique et partage des exemples publics. Vous exécutez le code localement, sur vos propres données.</p>
            </div>
            <a class="button button-secondary" href="#contenu">En savoir plus</a>
        </div>
    </section>

    <section class="container section section-bordered" id="compte" aria-labelledby="account-title">
        <div class="section-heading">
            <div>
            <p class="eyebrow">Rejoindre la communauté</p>
            <h2 id="account-title">Un accès réservé aux membres validés</h2>
            <p>Les fiches publiées et la recherche sont réservées aux comptes validés.</p>
            <div class="hero-actions">
                <a class="button button-primary" href="{{ route('register') }}">Créer un compte <i data-lucide="arrow-right" aria-hidden="true"></i></a>
                <a class="button button-secondary" href="{{ route('login') }}">Se connecter</a>
            </div>
            </div>
        </div>
    </section>
@endsection
