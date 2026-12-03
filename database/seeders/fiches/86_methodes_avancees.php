<?php

// Lot 86 : méthodes avancées et domaines spécialisés, douze fiches.
// Code non exécuté : PyMC, rstanarm, lifelines, PySAL, igraph, Gymnasium, samplics, limma,
// pyextremes, scikit-fda et les autres outils de ce lot ne sont pas installés sur la machine de vérification.
// Ce lot déclare aussi les outils utilisés par le lot 87 (éthique, droit et qualité des données).

$partie = 'Partie 16 : Méthodes avancées et domaines spécialisés';

$fiches = [
    [
        'slug' => 'statistique-bayesienne',
        'title' => 'Statistique bayésienne : a priori, a posteriori et MCMC',
        'level' => 'avance',
        'summary' => 'Combiner une loi a priori et la vraisemblance des données pour obtenir une loi a posteriori, l’approcher par MCMC et vérifier les chaînes avant de conclure.',
        'principle' => 'En statistique bayésienne, un paramètre inconnu (par exemple l’effet d’une heure de révision sur une note) n’est pas une valeur fixe à estimer mais une grandeur incertaine décrite par une loi de probabilité. On part d’une loi a priori (prior), qui résume ce que l’on sait avant de voir les données. La vraisemblance (likelihood) dit à quel point chaque valeur du paramètre rend les données observées plausibles. La règle de Bayes combine les deux et donne la loi a posteriori (posterior) : a posteriori proportionnel à a priori fois vraisemblance. Cette loi se calcule rarement à la main ; on la représente par des milliers de tirages obtenus par MCMC (Markov chain Monte Carlo, chaînes de Markov Monte-Carlo), ici avec l’algorithme NUTS. Avant d’interpréter, on vérifie que plusieurs chaînes indépendantes ont convergé vers la même loi (R-hat proche de 1, taille d’échantillon effective suffisante, pas de divergences). On peut alors répondre directement à des questions comme « quelle est la probabilité que l’effet soit positif ».',
        'when_to_use' => [
            'Vous disposez d’une connaissance préalable crédible (études antérieures, avis d’experts) et voulez l’intégrer explicitement à l’analyse.',
            'Vous voulez exprimer le résultat en probabilités sur le paramètre (« 97 % de chances que l’effet dépasse 0,5 ») plutôt qu’en p-valeur.',
            'Le modèle est complexe (effets hiérarchiques, petits groupes, données manquantes) et l’approche fréquentiste devient instable.',
        ],
        'when_to_avoid' => [
            'Le jeu de données est très grand et le modèle simple : l’estimation classique donne le même résultat beaucoup plus vite.',
            'Vous ne pouvez pas justifier vos lois a priori devant vos lecteurs : testez au moins plusieurs a priori (analyse de sensibilité).',
            'Les diagnostics MCMC restent mauvais (R-hat supérieur à 1,01, divergences) malgré un reparamétrage : les tirages ne représentent pas la loi a posteriori.',
        ],
        'result_reading' => 'Le tableau de az.summary (Python) ou de summary (R) donne une ligne par paramètre : la moyenne a posteriori, l’écart-type, un intervalle de crédibilité à 95 % (colonnes hdi_2.5% et hdi_97.5% en Python, 2.5% et 97.5% en R), puis les diagnostics. Les données étant simulées avec une pente de 0,9 et une ordonnée à l’origine de 8, les moyennes a posteriori de beta et alpha doivent en être proches, et sigma proche de 2. Vérifiez d’abord r_hat (Rhat en R) : toutes les valeurs doivent être inférieures à 1,01. Les tailles d’échantillon effectives (ess_bulk, ess_tail, n_eff) doivent se compter en centaines ; une valeur de quelques dizaines signale des chaînes très autocorrélées. Le nombre de divergences doit être nul. Les probabilités a posteriori P(beta > 0) et P(beta > 0.5) se lisent directement : une valeur proche de 1 signifie que, compte tenu de l’a priori et des données, l’effet est presque certainement supérieur au seuil. Sur le graphique des traces, les chaînes doivent se mélanger comme un « ruban » horizontal sans tendance ; sur la vérification prédictive, la densité des données observées doit se trouver au milieu des densités simulées.',
        'report_sentence' => 'Dans un modèle de régression bayésien (a priori normal centré sur 0 et d’écart-type 2 pour la pente), chaque heure de révision supplémentaire est associée à une hausse moyenne a posteriori de la note de [0,9] point (intervalle de crédibilité à 95 % [a ; b]) ; la probabilité a posteriori que l’effet soit positif vaut [0,99] (4 chaînes, R-hat inférieur à 1,01).',
        'common_errors' => [
            'Choisir un a priori très resserré sans justification : il domine les données et le résultat ne reflète plus que l’hypothèse de départ.',
            'Interpréter les résultats sans regarder R-hat, les tailles d’échantillon effectives et les divergences : des chaînes non convergées donnent des moyennes fausses.',
            'Confondre l’intervalle de crédibilité (probabilité que le paramètre soit dans l’intervalle, sachant les données) et l’intervalle de confiance fréquentiste.',
            'Oublier la vérification prédictive a posteriori : un modèle peut converger parfaitement et pourtant mal décrire les données.',
            'Utiliser une loi normale pour un écart-type ou une proportion : choisissez des a priori qui respectent le domaine du paramètre (HalfNormal, Exponentielle, Beta).',
        ],
        'program_part' => $partie,
        'visualization' => 'distribution',
        'taxonomies' => ['domaine-methodes-avancees', 'domaine-statistique', 'objectif-liaison', 'etape-entrainer', 'etape-interpreter', 'outil-pymc', 'outil-arviz', 'outil-rstanarm'],
        'variants' => [
            [
                'slug' => 'python-pymc',
                'language' => 'python',
                'libraries' => ['pymc', 'arviz', 'numpy', 'matplotlib'],
                'target_versions' => ['Python 3.12', 'PyMC 5.16', 'ArviZ 0.19', 'NumPy 2.1'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np
import pymc as pm
import arviz as az
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt

# Données simulées : heures de révision et note obtenue.
rng = np.random.default_rng(42)
n = 60
heures = rng.uniform(0, 10, n)
note = 8 + 0.9 * heures + rng.normal(0, 2, n)

with pm.Model() as modele:
    # A priori : ce que l'on suppose avant de voir les données.
    alpha = pm.Normal("alpha", mu=10, sigma=5)
    beta = pm.Normal("beta", mu=0, sigma=2)
    sigma = pm.HalfNormal("sigma", sigma=5)
    # Vraisemblance : comment les notes sont générées à partir des paramètres.
    pm.Normal("note", mu=alpha + beta * heures, sigma=sigma, observed=note)
    # A posteriori : échantillonnage MCMC (algorithme NUTS), 4 chaînes.
    trace = pm.sample(draws=1000, tune=1000, chains=4, target_accept=0.9, random_seed=42)
    pm.sample_posterior_predictive(trace, extend_inferencedata=True, random_seed=42)

# Diagnostics : r_hat proche de 1, ess_bulk et ess_tail de plusieurs centaines.
resume = az.summary(trace, var_names=["alpha", "beta", "sigma"], hdi_prob=0.95)
print(resume.round(3))
print("Divergences :", int(trace.sample_stats["diverging"].sum()))

# Questions posées directement à la loi a posteriori de beta.
beta_post = trace.posterior["beta"].values.ravel()
print("P(beta > 0)   :", round(float((beta_post > 0).mean()), 3))
print("P(beta > 0.5) :", round(float((beta_post > 0.5).mean()), 3))

# Graphiques : traces des chaînes, puis vérification prédictive a posteriori.
az.plot_trace(trace, var_names=["alpha", "beta", "sigma"])
plt.savefig("bayes-traces.png", dpi=110, bbox_inches="tight")
az.plot_ppc(trace, num_pp_samples=100)
plt.savefig("bayes-ppc.png", dpi=110, bbox_inches="tight")
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'PyMC décrit le modèle et lance l’échantillonnage ; ArviZ résume et représente les tirages. matplotlib.use("Agg") permet d’enregistrer les graphiques sans fenêtre, par exemple sur un serveur.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Simuler les données', 'explanation' => 'On fabrique 60 étudiants dont la note vaut 8 plus 0,9 point par heure de révision, plus un bruit d’écart-type 2. Connaître les vraies valeurs permet de vérifier que le modèle les retrouve. La graine 42 rend la simulation reproductible.', 'line_start' => 8, 'line_end' => 12],
                    ['title' => 'Écrire le modèle : a priori et vraisemblance', 'explanation' => 'Tout ce qui est déclaré dans le bloc with appartient au modèle. alpha et beta reçoivent des a priori normaux assez larges ; sigma, qui ne peut pas être négatif, reçoit une loi demi-normale. La ligne observed=note relie le modèle aux données : c’est la vraisemblance.', 'line_start' => 14, 'line_end' => 20],
                    ['title' => 'Échantillonner la loi a posteriori', 'explanation' => 'pm.sample lance 4 chaînes NUTS : 1000 itérations de chauffe (tune), jetées, puis 1000 tirages conservés par chaîne. target_accept=0.9 rend les pas plus prudents, ce qui réduit les divergences. sample_posterior_predictive simule de nouvelles notes à partir de chaque tirage, pour la vérification prédictive.', 'line_start' => 21, 'line_end' => 23],
                    ['title' => 'Lire les diagnostics', 'explanation' => 'az.summary calcule moyenne, écart-type, intervalle de plus haute densité à 95 %, r_hat et tailles d’échantillon effectives. Le nombre de transitions divergentes est stocké dans sample_stats : il doit valoir 0.', 'line_start' => 25, 'line_end' => 28],
                    ['title' => 'Interroger la loi a posteriori', 'explanation' => 'ravel met bout à bout les tirages des 4 chaînes. La proportion de tirages supérieurs à un seuil estime directement la probabilité a posteriori que beta dépasse ce seuil.', 'line_start' => 30, 'line_end' => 33],
                    ['title' => 'Contrôler visuellement', 'explanation' => 'plot_trace montre, pour chaque paramètre, la densité a posteriori et l’évolution des tirages de chaque chaîne. plot_ppc superpose la distribution des notes observées et celle de 100 jeux simulés par le modèle.', 'line_start' => 35, 'line_end' => 39],
                ],
                'parameters' => [
                    ['name' => 'sigma des a priori', 'role' => 'Largeur des lois a priori de alpha et beta.', 'effect_if_increased' => 'Un a priori plus large laisse davantage parler les données ; trop étroit, il impose sa valeur.', 'starting_value' => '2 à 5 fois l’ordre de grandeur plausible du paramètre'],
                    ['name' => 'draws / tune', 'role' => 'Nombre de tirages conservés et d’itérations de chauffe par chaîne.', 'effect_if_increased' => 'Plus de tirages augmente la taille d’échantillon effective et la précision, au prix du temps de calcul.', 'starting_value' => '1000 / 1000'],
                    ['name' => 'chains', 'role' => 'Nombre de chaînes indépendantes, nécessaire au calcul de R-hat.', 'effect_if_increased' => 'Plus de chaînes rend le diagnostic de convergence plus fiable.', 'starting_value' => '4'],
                    ['name' => 'target_accept', 'role' => 'Taux d’acceptation visé par NUTS.', 'effect_if_increased' => 'Une valeur plus proche de 1 réduit les divergences mais ralentit l’échantillonnage.', 'starting_value' => '0.8 par défaut, 0.9 à 0.95 en cas de divergences'],
                    ['name' => 'hdi_prob', 'role' => 'Probabilité couverte par l’intervalle de crédibilité affiché.', 'effect_if_increased' => 'Une valeur plus élevée donne un intervalle plus large.', 'starting_value' => '0.95'],
                ],
            ],
            [
                'slug' => 'r-rstanarm',
                'language' => 'r',
                'libraries' => ['rstanarm', 'bayesplot', 'ggplot2'],
                'target_versions' => ['R 4.4', 'rstanarm 2.32', 'bayesplot 1.11', 'ggplot2 3.5'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(rstanarm)
  library(bayesplot)
  library(ggplot2)
})

# Mêmes données simulées qu'en Python (tirages différents).
set.seed(42)
n <- 60
heures <- runif(n, 0, 10)
note <- 8 + 0.9 * heures + rnorm(n, 0, 2)
donnees <- data.frame(heures, note)

# A priori explicites, vraisemblance gaussienne, 4 chaînes MCMC.
modele <- stan_glm(
  note ~ heures, data = donnees, family = gaussian(),
  prior_intercept = normal(10, 5), prior = normal(0, 2),
  prior_aux = exponential(0.5),
  chains = 4, iter = 2000, warmup = 1000, seed = 42, refresh = 0
)
print(prior_summary(modele))

# Résumé : moyenne, quantiles, Rhat et n_eff pour chaque paramètre.
print(summary(modele, probs = c(0.025, 0.5, 0.975), digits = 3))
print(posterior_interval(modele, prob = 0.95))

# Probabilités a posteriori sur la pente de heures.
tirages <- as.matrix(modele)
cat("P(pente > 0)   :", round(mean(tirages[, "heures"] > 0), 3), "\n")
cat("P(pente > 0.5) :", round(mean(tirages[, "heures"] > 0.5), 3), "\n")

# Traces des chaînes et vérification prédictive a posteriori.
traces <- mcmc_trace(as.array(modele), pars = c("(Intercept)", "heures", "sigma"))
ggsave("bayes-traces-r.png", traces, width = 7, height = 4.5, dpi = 110)
ggsave("bayes-ppc-r.png", pp_check(modele, nreps = 100), width = 7, height = 4.5, dpi = 110)
RCODE,
                'explanations' => [
                    ['title' => 'Charger les packages', 'explanation' => 'rstanarm fournit des modèles bayésiens déjà compilés pour Stan, ce qui évite plusieurs minutes de compilation (brms est plus souple mais compile chaque modèle). bayesplot dessine les diagnostics, ggplot2 sert à les enregistrer.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Simuler les données', 'explanation' => 'Même mécanisme qu’en Python : note égale à 8 plus 0,9 point par heure, plus un bruit d’écart-type 2. Les générateurs aléatoires de R et de NumPy diffèrent : les chiffres exacts ne seront pas identiques entre les deux langages.', 'line_start' => 7, 'line_end' => 12],
                    ['title' => 'Ajuster le modèle bayésien', 'explanation' => 'stan_glm s’écrit comme lm, avec en plus les a priori. prior_intercept porte sur l’ordonnée à l’origine calculée avec les variables centrées (rstanarm centre les prédicteurs par défaut), prior sur la pente et prior_aux sur l’écart-type résiduel sigma. iter compte la chauffe (warmup) : il reste 1000 tirages par chaîne. refresh = 0 masque la progression. prior_summary affiche les a priori réellement utilisés.', 'line_start' => 14, 'line_end' => 21],
                    ['title' => 'Résumer la loi a posteriori', 'explanation' => 'summary affiche pour chaque paramètre la moyenne, l’écart-type et les quantiles demandés, puis la section des diagnostics MCMC avec Rhat et n_eff. posterior_interval donne directement les intervalles de crédibilité à 95 %.', 'line_start' => 23, 'line_end' => 25],
                    ['title' => 'Calculer des probabilités a posteriori', 'explanation' => 'as.matrix renvoie une ligne par tirage et une colonne par paramètre. La moyenne d’une condition logique (tirage supérieur au seuil) donne la proportion de tirages qui la vérifient, donc la probabilité a posteriori.', 'line_start' => 27, 'line_end' => 30],
                    ['title' => 'Enregistrer les graphiques de contrôle', 'explanation' => 'mcmc_trace trace les tirages de chaque chaîne au fil des itérations ; as.array conserve la séparation entre chaînes. pp_check superpose la densité des notes observées et celles de 100 jeux simulés par le modèle.', 'line_start' => 32, 'line_end' => 35],
                ],
                'parameters' => [
                    ['name' => 'prior = normal(0, 2)', 'role' => 'Loi a priori de la pente.', 'effect_if_increased' => 'Un écart-type plus grand rend l’a priori moins informatif.', 'starting_value' => 'normal(0, 2.5) est la valeur par défaut, mise à l’échelle des données'],
                    ['name' => 'prior_aux', 'role' => 'A priori de l’écart-type résiduel sigma.', 'effect_if_increased' => 'Un taux plus faible dans exponential() autorise de plus grands écarts-types.', 'starting_value' => 'exponential(1) par défaut'],
                    ['name' => 'iter / warmup', 'role' => 'Itérations totales et itérations de chauffe par chaîne.', 'effect_if_increased' => 'Plus d’itérations améliore n_eff et la stabilité des estimations.', 'starting_value' => '2000 / 1000'],
                    ['name' => 'nreps', 'role' => 'Nombre de jeux simulés affichés par pp_check.', 'effect_if_increased' => 'Plus de jeux rend la bande simulée plus lisible, mais le graphique plus lent.', 'starting_value' => '50 à 100'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'inference-causale',
        'title' => 'Inférence causale : DAG, score de propension, différence de différences',
        'level' => 'avance',
        'summary' => 'Passer de la corrélation à l’effet causal : dessiner un DAG, corriger un facteur de confusion par score de propension, estimer une différence de différences et une discontinuité.',
        'principle' => 'Une différence de moyennes entre personnes formées et non formées ne mesure pas l’effet de la formation si un troisième facteur, ici l’âge, influence à la fois le fait de se former et le salaire : c’est un facteur de confusion. On commence par dessiner un DAG (directed acyclic graph, graphe orienté acyclique) qui relie les variables par des flèches de cause à effet ; il indique sur quelles variables il faut ajuster (critère de la porte dérobée). Le score de propension est la probabilité d’être traité sachant ces variables ; en appariant ou en pondérant les individus selon ce score, on compare des groupes devenus semblables. Quand le traitement touche un groupe à une date précise, la différence de différences compare l’évolution du groupe traité à celle d’un groupe témoin, en supposant que les deux auraient évolué en parallèle sans traitement. Quand le traitement dépend d’un seuil (une bourse attribuée à partir de 12 sur 20), la régression sur discontinuité compare les individus juste au-dessus et juste au-dessous du seuil. Aucune de ces méthodes ne crée de causalité à partir de rien : chacune repose sur une hypothèse que l’on doit argumenter.',
        'when_to_use' => [
            'Vous ne pouvez pas faire d’expérience aléatoire (raisons éthiques, coût, données déjà collectées) mais voulez estimer l’effet d’une action.',
            'Vous connaissez assez le domaine pour dessiner un DAG crédible et mesurer les principaux facteurs de confusion.',
            'Une politique, une mesure ou un seuil a créé une situation proche d’une expérience (expérience naturelle).',
        ],
        'when_to_avoid' => [
            'Un facteur de confusion important n’est pas mesuré : le score de propension ne corrige que les variables observées.',
            'Les groupes traité et témoin avaient déjà des tendances différentes avant la mesure : l’hypothèse de tendances parallèles de la différence de différences tombe.',
            'Les individus peuvent manipuler leur position autour du seuil (notes arrondies vers le haut) : la discontinuité n’est plus comparable à un tirage au sort local.',
        ],
        'result_reading' => 'Les données sont simulées avec un effet vrai de 150 pour la formation, 4 pour la mesure de la différence de différences et 6 pour la bourse : ce sont les valeurs que les estimateurs corrects doivent approcher. L’écart naïf doit être nettement supérieur à 150, car les personnes formées sont en moyenne plus âgées et l’âge augmente le salaire ; l’effet ajusté et l’effet IPW (ou après appariement en R) doivent s’en rapprocher. Le résumé des scores de propension par groupe montre le recouvrement : si un groupe a des scores proches de 0 et l’autre proches de 1, les poids explosent et l’estimation devient fragile. Dans le tableau de la différence de différences, seul le coefficient traitee:apres est l’effet causal ; traitee mesure l’écart initial entre groupes et apres l’évolution commune. Pour la discontinuité, le coefficient bourse est le saut de la courbe au seuil. En R, la colonne Std. Mean Diff. de l’appariement doit être proche de 0 (moins de 0,1 en valeur absolue) : c’est le signe d’un bon équilibre sur l’âge.',
        'report_sentence' => 'Après pondération par l’inverse du score de propension (âge comme facteur de confusion, choisi à partir du DAG), la formation est associée à une hausse moyenne du salaire de [150] euros (IC à 95 % [a ; b]) ; l’écart brut, sans ajustement, était de [x] euros.',
        'common_errors' => [
            'Ajuster sur une variable causée par le traitement (un médiateur ou un collisionneur) : on bloque une partie de l’effet ou on crée un biais au lieu de le corriger.',
            'Ne pas vérifier l’équilibre des covariables après appariement ou pondération : un score de propension mal spécifié laisse les groupes différents.',
            'Appliquer une différence de différences sans regarder les tendances avant traitement sur plusieurs périodes.',
            'Choisir la fenêtre de la discontinuité après avoir regardé les résultats : fixez-la à l’avance ou utilisez une méthode de choix automatique (rdrobust).',
            'Présenter un effet causal estimé sur données observationnelles sans énoncer les hypothèses (absence de confusion non mesurée, tendances parallèles, continuité au seuil).',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-methodes-avancees', 'objectif-mesurer-effet', 'etape-interpreter', 'outil-statsmodels', 'outil-pandas', 'outil-matchit', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-statsmodels',
                'language' => 'python',
                'libraries' => ['statsmodels', 'pandas', 'numpy'],
                'target_versions' => ['Python 3.12', 'statsmodels 0.14', 'pandas 2.2', 'NumPy 2.1'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np
import pandas as pd
import statsmodels.formula.api as smf

# Graphe causal (DAG) supposé : l'âge influence la formation et le salaire,
# la formation influence le salaire. L'âge est un facteur de confusion.
rng = np.random.default_rng(42)
n = 2000
age = rng.uniform(20, 60, n)
formation = rng.binomial(1, 1 / (1 + np.exp(-(age - 40) / 8)))
salaire = 1500 + 20 * age + 150 * formation + rng.normal(0, 200, n)
df = pd.DataFrame({"age": age, "formation": formation, "salaire": salaire})

# 1. Comparaison naïve, puis ajustement sur le facteur de confusion.
moyennes = df.groupby("formation")["salaire"].mean()
print("Écart naïf :", round(moyennes[1] - moyennes[0], 1))
ajuste = smf.ols("salaire ~ formation + age", data=df).fit()
print("Effet ajusté :", round(ajuste.params["formation"], 1))

# 2. Score de propension et pondération par l'inverse de la probabilité (IPW).
df["ps"] = smf.logit("formation ~ age", data=df).fit(disp=0).predict(df)
print(df.groupby("formation")["ps"].describe().round(3))
poids = np.where(df["formation"] == 1, 1 / df["ps"], 1 / (1 - df["ps"]))
ipw = smf.wls("salaire ~ formation", data=df, weights=poids).fit(cov_type="HC1")
print("Effet IPW :", round(ipw.params["formation"], 1))

# 3. Différence de différences : 2 groupes, 200 observations par groupe et par période.
panel = pd.DataFrame({
    "traitee": np.repeat([0, 1], 400),
    "apres": np.tile(np.repeat([0, 1], 200), 2),
})
panel["y"] = (50 + 5 * panel["traitee"] + 3 * panel["apres"]
              + 4 * panel["traitee"] * panel["apres"] + rng.normal(0, 2, 800))
did = smf.ols("y ~ traitee * apres", data=panel).fit(cov_type="HC1")
print(did.summary().tables[1])

# 4. Régression sur discontinuité : bourse si note >= 12, fenêtre de 2 points.
note = rng.uniform(6, 18, n)
rd = pd.DataFrame({"x": note - 12, "bourse": (note >= 12).astype(int)})
rd["y"] = 40 + 2 * note + 6 * rd["bourse"] + rng.normal(0, 3, n)
rdd = smf.ols("y ~ bourse * x", data=rd[rd["x"].abs() <= 2]).fit(cov_type="HC1")
print("Saut à la discontinuité :", round(rdd.params["bourse"], 2))
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'L’interface par formules de statsmodels (smf) écrit les modèles comme en R : « salaire ~ formation + age ». La librairie DoWhy permet en plus de déclarer le DAG et de tester la robustesse ; ici, tout est fait à la main pour voir chaque étape.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Simuler des données avec un facteur de confusion', 'explanation' => 'La probabilité de suivre la formation augmente avec l’âge (courbe logistique centrée sur 40 ans), et l’âge augmente aussi le salaire. L’effet vrai de la formation est fixé à 150 euros : on pourra juger chaque estimateur.', 'line_start' => 5, 'line_end' => 12],
                    ['title' => 'Comparer naïvement, puis ajuster', 'explanation' => 'L’écart de moyennes mélange l’effet de la formation et celui de l’âge. Ajouter l’âge dans la régression ferme le « chemin de porte dérobée » formation, âge, salaire indiqué par le DAG.', 'line_start' => 14, 'line_end' => 18],
                    ['title' => 'Pondérer par le score de propension', 'explanation' => 'Une régression logistique estime pour chaque personne la probabilité d’être formée sachant son âge. describe permet de vérifier le recouvrement des scores entre les deux groupes. Chaque formé reçoit le poids 1/ps et chaque non formé 1/(1-ps) : la population pondérée ressemble à un essai où la formation aurait été tirée au sort. cov_type="HC1" donne des erreurs-types robustes.', 'line_start' => 20, 'line_end' => 25],
                    ['title' => 'Estimer une différence de différences', 'explanation' => 'Le tableau croise groupe (traitee) et période (apres). Dans la formule traitee * apres, statsmodels crée les deux effets principaux et leur interaction traitee:apres, qui est l’estimation de l’effet de la mesure. Sur de vraies données de panel, utilisez des erreurs-types groupées par individu (cov_type="cluster").', 'line_start' => 27, 'line_end' => 35],
                    ['title' => 'Estimer une régression sur discontinuité', 'explanation' => 'x est la distance au seuil de 12. On garde les notes à moins de 2 points du seuil et l’on ajuste une droite de chaque côté (bourse * x). Le coefficient bourse mesure le saut au seuil, c’est-à-dire l’effet local de la bourse.', 'line_start' => 37, 'line_end' => 42],
                ],
                'parameters' => [
                    ['name' => 'Variables d’ajustement', 'role' => 'Facteurs de confusion inclus dans la régression et dans le score de propension, choisis à partir du DAG.', 'effect_if_increased' => 'Ajouter un vrai facteur de confusion réduit le biais ; ajouter un médiateur ou un collisionneur en crée un.', 'starting_value' => 'Les causes communes du traitement et du résultat'],
                    ['name' => 'weights (IPW)', 'role' => 'Poids 1/ps pour les traités et 1/(1-ps) pour les témoins.', 'effect_if_increased' => 'Des scores proches de 0 ou 1 donnent des poids énormes et une variance élevée ; on peut tronquer les poids aux 1er et 99e percentiles.', 'starting_value' => 'Poids non tronqués, recouvrement vérifié'],
                    ['name' => 'cov_type', 'role' => 'Méthode de calcul des erreurs-types.', 'effect_if_increased' => '"cluster" avec groups=... tient compte des observations répétées d’un même individu.', 'starting_value' => '"HC1"'],
                    ['name' => 'Fenêtre de la discontinuité', 'role' => 'Distance maximale au seuil des observations gardées.', 'effect_if_increased' => 'Une fenêtre plus large réduit la variance mais augmente le biais si la relation n’est pas linéaire.', 'starting_value' => '2 points, puis analyse de sensibilité avec 1 et 3'],
                ],
            ],
            [
                'slug' => 'r-matchit',
                'language' => 'r',
                'libraries' => ['MatchIt'],
                'target_versions' => ['R 4.4', 'MatchIt 4.5'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(MatchIt))
set.seed(42)

# DAG supposé : l'âge influence la formation et le salaire (facteur de confusion).
n <- 2000
age <- runif(n, 20, 60)
formation <- rbinom(n, 1, plogis((age - 40) / 8))
salaire <- 1500 + 20 * age + 150 * formation + rnorm(n, 0, 200)
df <- data.frame(age, formation, salaire)
cat("Écart naïf :", round(diff(tapply(df$salaire, df$formation, mean)), 1), "\n")

# Score de propension (régression logistique) et appariement au plus proche voisin.
appariement <- matchit(formation ~ age, data = df, method = "nearest",
                       distance = "glm", caliper = 0.1, ratio = 1)
print(summary(appariement)$sum.matched[, "Std. Mean Diff.", drop = FALSE])
apparies <- match.data(appariement)
effet_app <- lm(salaire ~ formation + age, data = apparies, weights = weights)
cat("Effet après appariement :", round(coef(effet_app)["formation"], 1), "\n")

# Différence de différences : groupe traité ou non, avant ou après la mesure.
panel <- expand.grid(individu = 1:200, apres = 0:1, traitee = 0:1)
panel$y <- 50 + 5 * panel$traitee + 3 * panel$apres +
  4 * panel$traitee * panel$apres + rnorm(nrow(panel), 0, 2)
did <- lm(y ~ traitee * apres, data = panel)
print(round(summary(did)$coefficients["traitee:apres", ], 3))

# Régression sur discontinuité : bourse si note >= 12, fenêtre de 2 points.
note <- runif(n, 6, 18)
rd <- data.frame(x = note - 12, bourse = as.integer(note >= 12))
rd$y <- 40 + 2 * note + 6 * rd$bourse + rnorm(n, 0, 3)
rdd <- lm(y ~ bourse * x, data = subset(rd, abs(x) <= 2))
print(round(summary(rdd)$coefficients["bourse", ], 3))
RCODE,
                'explanations' => [
                    ['title' => 'Charger MatchIt', 'explanation' => 'MatchIt réalise l’appariement sur score de propension et produit les diagnostics d’équilibre. set.seed fixe le hasard pour toutes les simulations qui suivent.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Simuler et mesurer l’écart naïf', 'explanation' => 'plogis est la fonction logistique : les personnes âgées se forment plus souvent. tapply calcule le salaire moyen de chaque groupe et diff l’écart entre formés et non formés, biaisé par l’âge.', 'line_start' => 4, 'line_end' => 10],
                    ['title' => 'Apparier sur le score de propension', 'explanation' => 'matchit estime le score avec une régression logistique (distance = "glm"), puis associe à chaque formé le non-formé au score le plus proche. caliper = 0.1 refuse les paires trop éloignées (0,1 écart-type du score). La colonne Std. Mean Diff. donne l’écart standardisé des moyennes d’âge après appariement. match.data renvoie les individus appariés et leurs poids, utilisés dans la régression finale. L’effet estimé est l’effet moyen chez les traités (ATT).', 'line_start' => 12, 'line_end' => 18],
                    ['title' => 'Différence de différences', 'explanation' => 'expand.grid crée toutes les combinaisons individu, période et groupe. Le coefficient de l’interaction traitee:apres est l’effet de la mesure. Pour plusieurs périodes et des dates de traitement décalées, le package did (Callaway et Sant’Anna) évite les biais du modèle à effets fixes classique.', 'line_start' => 20, 'line_end' => 25],
                    ['title' => 'Régression sur discontinuité', 'explanation' => 'On centre la note sur le seuil, on garde une fenêtre de 2 points et l’on ajuste une droite de chaque côté. Le coefficient bourse est le saut au seuil. Le package rdrobust choisit la fenêtre automatiquement et corrige l’intervalle de confiance.', 'line_start' => 27, 'line_end' => 32],
                ],
                'parameters' => [
                    ['name' => 'method', 'role' => 'Méthode d’appariement.', 'effect_if_increased' => '"full" ou "optimal" utilisent mieux les témoins que "nearest", au prix du calcul.', 'starting_value' => '"nearest"'],
                    ['name' => 'caliper', 'role' => 'Distance maximale autorisée entre deux individus appariés, en écarts-types du score.', 'effect_if_increased' => 'Un caliper plus large garde plus de paires mais de moins bonne qualité.', 'starting_value' => '0.1 à 0.2'],
                    ['name' => 'ratio', 'role' => 'Nombre de témoins associés à chaque traité.', 'effect_if_increased' => 'Plus de témoins réduit la variance mais rapproche des paires moins semblables.', 'starting_value' => '1'],
                    ['name' => 'Std. Mean Diff.', 'role' => 'Diagnostic d’équilibre : écart standardisé des moyennes après appariement.', 'effect_if_increased' => 'Une valeur supérieure à 0,1 en valeur absolue signale un déséquilibre à corriger.', 'starting_value' => 'Viser moins de 0,1'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'ab-testing',
        'title' => 'A/B testing : taille d’échantillon, test et pièges',
        'level' => 'intermediaire',
        'summary' => 'Planifier un test A/B (taille d’échantillon, puissance), comparer deux taux de conversion, éviter l’arrêt précoce et les tests multiples, puis lire le même test en bayésien.',
        'principle' => 'Un test A/B est une expérience contrôlée : les visiteurs sont répartis au hasard entre la version actuelle (A) et une nouvelle version (B), puis on compare un indicateur, souvent un taux de conversion. Le tirage au sort garantit que la seule différence systématique entre les groupes est la version vue, ce qui permet une conclusion causale. Avant de lancer le test, on fixe l’effet minimal qui aurait un intérêt (passer de 10 % à 12 %), le risque alpha et la puissance voulue ; on en déduit le nombre de visiteurs nécessaires par version. Le test est ensuite analysé une seule fois, à la taille prévue, avec un test de comparaison de deux proportions et un intervalle de confiance de l’écart. Regarder la p-valeur chaque jour et s’arrêter dès qu’elle passe sous 0,05 gonfle fortement le taux de faux positifs ; tester de nombreux indicateurs ou segments produit le même effet. L’approche bayésienne exprime le résultat autrement : la probabilité que B soit meilleur que A, à partir de lois Beta.',
        'when_to_use' => [
            'Vous pouvez répartir au hasard les utilisateurs entre deux versions d’une page, d’un e-mail ou d’un algorithme.',
            'L’indicateur principal est défini à l’avance et mesurable rapidement (clic, achat, inscription).',
            'Le trafic est suffisant pour atteindre la taille d’échantillon calculée dans un délai raisonnable.',
        ],
        'when_to_avoid' => [
            'Le trafic est trop faible pour détecter l’effet visé : le test durera des mois ou conclura à tort à l’absence d’effet.',
            'Les observations ne sont pas indépendantes (un même client compté plusieurs fois, contamination entre groupes) : le test de proportions classique sous-estime l’incertitude.',
            'Vous ne pouvez pas tirer au sort l’exposition : il faut alors des méthodes d’inférence causale observationnelle.',
        ],
        'result_reading' => 'La première ligne donne le nombre de visiteurs nécessaires par version : de l’ordre de 2 000 pour détecter un passage de 10 % à 12 % avec 80 % de puissance. Le test affiche ensuite les deux taux observés, la statistique z, la p-valeur et l’intervalle de confiance à 95 % de l’écart B moins A. Comme les données sont simulées avec un vrai écart de 2 points, la p-valeur sera le plus souvent faible, mais pas toujours : avec 80 % de puissance, un test sur cinq passe à côté de l’effet. Si l’intervalle contient 0, la différence n’est pas établie. La simulation A/A est le point clé : alors qu’il n’existe aucune différence, la proportion de tests déclarés significatifs avec arrêt précoce dépasse nettement les 5 % annoncés (souvent autour de 10 % ou plus). Enfin, P(B meilleur que A) est une probabilité a posteriori : une valeur de 0,95 signifie que, sous un a priori uniforme, B a 95 % de chances d’avoir un taux supérieur ; l’intervalle de crédibilité de l’écart dit de combien.',
        'report_sentence' => 'Sur [n] visiteurs par version (taille fixée à l’avance pour une puissance de 80 %), le taux de conversion passe de [10,1] % pour A à [12,0] % pour B, soit un écart de [1,9] point (IC à 95 % [a ; b], test z de deux proportions, p = [p]).',
        'common_errors' => [
            'Arrêter le test dès que la p-valeur passe sous 0,05 : sans méthode séquentielle prévue (alpha spending, test séquentiel), le risque d’erreur réel dépasse largement 5 %.',
            'Analyser vingt indicateurs ou segments et ne retenir que celui qui est significatif, sans correction pour tests multiples.',
            'Calculer la taille d’échantillon après coup, ou ne pas la calculer : un test sans puissance suffisante ne permet pas de conclure à l’absence d’effet.',
            'Oublier de vérifier la répartition (sample ratio mismatch) : un écart important entre les effectifs prévus et observés révèle un bug d’affectation.',
            'Lancer le test sur une période trop courte qui ne couvre pas un cycle complet (jours de semaine et week-end).',
        ],
        'program_part' => $partie,
        'visualization' => 'hypothesis-test',
        'taxonomies' => ['domaine-methodes-avancees', 'domaine-statistique', 'objectif-mesurer-effet', 'objectif-comparer-groupes', 'etape-evaluer', 'outil-statsmodels', 'outil-numpy', 'outil-pwr', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-statsmodels',
                'language' => 'python',
                'libraries' => ['statsmodels', 'numpy'],
                'target_versions' => ['Python 3.12', 'statsmodels 0.14', 'NumPy 2.1'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np
from statsmodels.stats.power import NormalIndPower
from statsmodels.stats.proportion import (proportion_effectsize, proportions_ztest,
                                          confint_proportions_2indep)

# 1. Taille d'échantillon, fixée AVANT le test : passer de 10 % à 12 % de conversion.
effet = proportion_effectsize(0.12, 0.10)
n = NormalIndPower().solve_power(effect_size=effet, alpha=0.05, power=0.8, ratio=1)
n = int(np.ceil(n))
print("Visiteurs nécessaires par version :", n)

# 2. Données simulées et test bilatéral de deux proportions.
rng = np.random.default_rng(42)
conv_a = rng.binomial(1, 0.10, n)
conv_b = rng.binomial(1, 0.12, n)
succes = np.array([conv_b.sum(), conv_a.sum()])
z, p = proportions_ztest(succes, np.array([n, n]))
bas, haut = confint_proportions_2indep(succes[0], n, succes[1], n, method="wald")
print(f"Taux A = {conv_a.mean():.4f}, taux B = {conv_b.mean():.4f}")
print(f"z = {z:.2f}, p = {p:.4f}, écart B - A : IC 95 % [{bas:.4f} ; {haut:.4f}]")

# 3. Piège de l'arrêt précoce : test A/A (aucune différence réelle)
#    où l'on regarde la p-valeur tous les 500 visiteurs.
faux_positifs = 0
for _ in range(1000):
    a = rng.binomial(1, 0.10, n)
    b = rng.binomial(1, 0.10, n)
    for k in range(500, n + 1, 500):
        if proportions_ztest([b[:k].sum(), a[:k].sum()], [k, k])[1] < 0.05:
            faux_positifs += 1
            break
print("Faux positifs avec arrêt précoce :", faux_positifs / 1000)

# 4. Approche bayésienne : a priori Beta(1, 1), loi a posteriori Beta.
post_a = rng.beta(1 + conv_a.sum(), 1 + n - conv_a.sum(), 100_000)
post_b = rng.beta(1 + conv_b.sum(), 1 + n - conv_b.sum(), 100_000)
print("P(B meilleur que A) :", round(float((post_b > post_a).mean()), 3))
print("Écart B - A (crédibilité 95 %) :", np.round(np.quantile(post_b - post_a, [0.025, 0.975]), 4))
PY,
                'explanations' => [
                    ['title' => 'Importer les fonctions de puissance et de test', 'explanation' => 'NormalIndPower calcule la puissance d’un test sur deux échantillons indépendants ; le module proportion fournit la taille d’effet, le test z et l’intervalle de confiance de l’écart de deux proportions.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Calculer la taille d’échantillon', 'explanation' => 'proportion_effectsize transforme les deux taux en taille d’effet h de Cohen. solve_power cherche le paramètre laissé vide, ici le nombre d’observations par groupe, pour alpha = 0,05 et une puissance de 80 %. On arrondit à l’entier supérieur.', 'line_start' => 6, 'line_end' => 10],
                    ['title' => 'Tester la différence', 'explanation' => 'On simule n visiteurs par version, convertis avec probabilité 10 % (A) et 12 % (B). proportions_ztest compare les deux taux (test bilatéral) et confint_proportions_2indep donne l’intervalle de confiance de l’écart entre la première proportion (B) et la seconde (A).', 'line_start' => 12, 'line_end' => 20],
                    ['title' => 'Mesurer le coût de l’arrêt précoce', 'explanation' => 'On répète 1000 tests A/A, sans aucune différence réelle. Dans chacun, on regarde la p-valeur après 500, 1000, 1500 visiteurs… et l’on s’arrête au premier résultat significatif. La proportion de tests « gagnants » est le vrai taux de faux positifs de cette pratique.', 'line_start' => 22, 'line_end' => 32],
                    ['title' => 'Lire le test en bayésien', 'explanation' => 'Avec un a priori Beta(1, 1) (uniforme) et des données binomiales, la loi a posteriori du taux est Beta(1 + conversions, 1 + échecs). On tire 100 000 valeurs pour chaque version ; la proportion de tirages où B dépasse A estime P(B meilleur que A), et les quantiles de l’écart donnent un intervalle de crédibilité.', 'line_start' => 34, 'line_end' => 38],
                ],
                'parameters' => [
                    ['name' => 'Effet minimal (0.12 contre 0.10)', 'role' => 'Plus petit écart qui justifierait de changer de version.', 'effect_if_increased' => 'Un effet visé plus grand demande beaucoup moins de visiteurs (la taille varie comme l’inverse du carré de l’effet).', 'starting_value' => 'Le gain qui a un intérêt économique'],
                    ['name' => 'power', 'role' => 'Probabilité de détecter l’effet s’il existe vraiment.', 'effect_if_increased' => 'Passer de 0,8 à 0,9 augmente la taille d’échantillon d’environ un tiers.', 'starting_value' => '0.8'],
                    ['name' => 'alpha', 'role' => 'Risque de conclure à un effet qui n’existe pas.', 'effect_if_increased' => 'Un alpha plus petit (correction pour tests multiples) demande plus de visiteurs.', 'starting_value' => '0.05'],
                    ['name' => 'Pas de 500 visiteurs', 'role' => 'Fréquence des regards sur la p-valeur dans la simulation d’arrêt précoce.', 'effect_if_increased' => 'Des regards plus fréquents augmentent encore le taux de faux positifs.', 'starting_value' => '500'],
                    ['name' => 'Beta(1, 1)', 'role' => 'A priori sur chaque taux de conversion.', 'effect_if_increased' => 'Un a priori informatif, par exemple Beta(10, 90), tire les estimations vers 10 % quand les données sont peu nombreuses.', 'starting_value' => 'Beta(1, 1)'],
                ],
            ],
            [
                'slug' => 'r-pwr',
                'language' => 'r',
                'libraries' => ['pwr'],
                'target_versions' => ['R 4.4', 'pwr 1.3'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(pwr))
set.seed(42)

# 1. Taille d'échantillon, fixée avant le test : passer de 10 % à 12 %.
calcul <- pwr.2p.test(h = ES.h(0.12, 0.10), sig.level = 0.05, power = 0.8)
n <- ceiling(calcul$n)
cat("Visiteurs nécessaires par version :", n, "\n")

# 2. Données simulées et test de deux proportions.
conv_a <- rbinom(n, 1, 0.10)
conv_b <- rbinom(n, 1, 0.12)
test <- prop.test(c(sum(conv_b), sum(conv_a)), c(n, n), correct = FALSE)
print(test)

# 3. Arrêt précoce sur un test A/A : on regarde tous les 500 visiteurs.
arret_precoce <- function() {
  a <- rbinom(n, 1, 0.10)
  b <- rbinom(n, 1, 0.10)
  for (k in seq(500, n, by = 500)) {
    p <- prop.test(c(sum(b[1:k]), sum(a[1:k])), c(k, k), correct = FALSE)$p.value
    if (p < 0.05) return(TRUE)
  }
  FALSE
}
cat("Faux positifs avec arrêt précoce :", mean(replicate(1000, arret_precoce())), "\n")

# 4. Approche bayésienne : a priori Beta(1, 1), loi a posteriori Beta.
post_a <- rbeta(1e5, 1 + sum(conv_a), 1 + n - sum(conv_a))
post_b <- rbeta(1e5, 1 + sum(conv_b), 1 + n - sum(conv_b))
cat("P(B meilleur que A) :", round(mean(post_b > post_a), 3), "\n")
print(round(quantile(post_b - post_a, c(0.025, 0.5, 0.975)), 4))
RCODE,
                'explanations' => [
                    ['title' => 'Charger pwr', 'explanation' => 'pwr regroupe les calculs de puissance classiques (proportions, moyennes, corrélations). La graine rend les simulations reproductibles.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Calculer la taille d’échantillon', 'explanation' => 'ES.h calcule la taille d’effet h de Cohen entre deux proportions. pwr.2p.test résout l’argument manquant, ici n, le nombre d’observations par groupe. ceiling arrondit à l’entier supérieur.', 'line_start' => 4, 'line_end' => 7],
                    ['title' => 'Tester la différence', 'explanation' => 'prop.test compare deux proportions et affiche les deux taux, la statistique du khi-deux (égale au carré du z), la p-valeur et l’intervalle de confiance de l’écart. correct = FALSE retire la correction de continuité, pour obtenir le même test que le z de Python.', 'line_start' => 9, 'line_end' => 13],
                    ['title' => 'Simuler l’arrêt précoce', 'explanation' => 'La fonction simule un test A/A, regarde la p-valeur tous les 500 visiteurs et renvoie TRUE au premier résultat significatif. replicate la lance 1000 fois ; la moyenne des TRUE est le taux réel de faux positifs.', 'line_start' => 15, 'line_end' => 25],
                    ['title' => 'Lire le test en bayésien', 'explanation' => 'rbeta tire 100 000 valeurs dans la loi a posteriori de chaque taux. La proportion de tirages où B dépasse A estime P(B meilleur que A) ; les quantiles de l’écart donnent sa médiane et un intervalle de crédibilité à 95 %.', 'line_start' => 27, 'line_end' => 31],
                ],
                'parameters' => [
                    ['name' => 'h (ES.h)', 'role' => 'Taille d’effet entre les deux taux visés.', 'effect_if_increased' => 'Un effet plus grand réduit fortement le nombre de visiteurs nécessaires.', 'starting_value' => 'ES.h(0.12, 0.10)'],
                    ['name' => 'power', 'role' => 'Puissance voulue du test.', 'effect_if_increased' => 'Une puissance plus élevée demande plus de visiteurs.', 'starting_value' => '0.8'],
                    ['name' => 'correct', 'role' => 'Correction de continuité de Yates dans prop.test.', 'effect_if_increased' => 'TRUE rend le test un peu plus conservateur (p-valeur plus grande).', 'starting_value' => 'FALSE pour de grands effectifs'],
                    ['name' => 'replicate(1000, …)', 'role' => 'Nombre de tests A/A simulés.', 'effect_if_increased' => 'Plus de répétitions rend l’estimation du taux de faux positifs plus précise.', 'starting_value' => '1000'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'analyse-survie',
        'title' => 'Analyse de survie : Kaplan-Meier, log-rank et modèle de Cox',
        'level' => 'avance',
        'summary' => 'Étudier un délai avant un événement en tenant compte de la censure : courbes de Kaplan-Meier, test du log-rank et modèle de Cox à risques proportionnels.',
        'principle' => 'L’analyse de survie étudie le temps écoulé avant un événement : un décès, une panne, une résiliation, une nouvelle arrestation. Sa difficulté propre est la censure : pour certains individus, l’événement n’a pas encore eu lieu à la fin du suivi. On sait seulement que leur durée dépasse le temps observé ; les retirer ou les traiter comme des événements fausserait les résultats. L’estimateur de Kaplan-Meier calcule, pas à pas, la probabilité de ne pas avoir connu l’événement au-delà de chaque instant, en utilisant toute l’information des individus censurés. Le test du log-rank compare deux courbes ou plus sur toute la durée du suivi. Le modèle de Cox explique le risque instantané (hazard) par plusieurs variables à la fois ; chaque coefficient se lit comme un rapport de risques (hazard ratio), supposé constant dans le temps : c’est l’hypothèse des risques proportionnels, qu’il faut vérifier. L’exemple utilise les données Rossi : 432 détenus libérés suivis 52 semaines, dont une partie a reçu une aide financière.',
        'when_to_use' => [
            'La variable d’intérêt est une durée avant un événement, et certains individus n’ont pas encore connu l’événement (censure à droite).',
            'Vous voulez comparer la « survie » de plusieurs groupes : clients avec ou sans offre, patients selon le traitement, machines selon le fournisseur.',
            'Vous voulez mesurer l’effet de plusieurs facteurs sur la vitesse de survenue de l’événement.',
        ],
        'when_to_avoid' => [
            'La censure dépend du risque d’événement (les patients qui vont mal quittent l’étude) : la censure doit être non informative.',
            'Les courbes de survie se croisent ou les résidus de Schoenfeld montrent un effet qui varie dans le temps : le modèle de Cox simple n’est plus adapté.',
            'Plusieurs événements concurrents sont possibles (décès d’une autre cause) : il faut un modèle à risques concurrents (Fine et Gray).',
        ],
        'result_reading' => 'La première sortie rappelle la part de durées censurées : dans les données Rossi, la majorité des individus n’ont pas été réarrêtés pendant les 52 semaines. Les probabilités de survie à 52 semaines (ou le tableau de summary aux temps 13, 26 et 52 en R) se lisent comme « proportion estimée de personnes non réarrêtées à cette date » ; le groupe avec aide doit avoir une valeur un peu plus élevée. Sur le graphique, chaque marche descendante correspond à des événements, les petites croix aux censures. Le log-rank donne une statistique du khi-deux et une p-valeur : avec ces données, l’écart entre les deux groupes est modéré, à la limite du seuil de 5 %, ce qui doit inciter à la prudence. Dans le modèle de Cox, exp(coef) est le rapport de risques : une valeur inférieure à 1 pour fin signifie un risque de réarrestation plus faible avec l’aide, à âge et passé judiciaire égaux ; une valeur supérieure à 1 pour prio indique que chaque condamnation antérieure augmente le risque. Enfin, check_assumptions et cox.zph testent les risques proportionnels : une p-valeur faible pour une variable (souvent age dans ces données) signale un effet qui change avec le temps.',
        'report_sentence' => 'Dans un modèle de Cox ajusté sur l’âge, l’origine, l’expérience professionnelle, la situation familiale, la libération conditionnelle et le nombre de condamnations antérieures, l’aide financière est associée à un risque de réarrestation plus faible (rapport de risques = [0,68], IC à 95 % [a ; b], p = [p]) ; l’hypothèse des risques proportionnels a été vérifiée par les résidus de Schoenfeld.',
        'common_errors' => [
            'Supprimer les individus censurés ou les compter comme des événements : les deux choix biaisent fortement l’estimation de la survie.',
            'Calculer une durée moyenne de survie simple alors que beaucoup d’observations sont censurées : utilisez la médiane de Kaplan-Meier ou la survie à une date donnée.',
            'Ne pas vérifier l’hypothèse des risques proportionnels du modèle de Cox.',
            'Interpréter exp(coef) comme un rapport de probabilités ou de durées : c’est un rapport de risques instantanés.',
            'Utiliser comme variable explicative une information connue seulement après le début du suivi (biais du temps immortel).',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-methodes-avancees', 'domaine-statistique', 'objectif-comparer-groupes', 'objectif-prevoir', 'etape-entrainer', 'etape-interpreter', 'outil-lifelines', 'outil-matplotlib', 'outil-survival', 'outil-survminer'],
        'variants' => [
            [
                'slug' => 'python-lifelines',
                'language' => 'python',
                'libraries' => ['lifelines', 'matplotlib'],
                'target_versions' => ['Python 3.12', 'lifelines 0.29', 'matplotlib 3.9'],
                'executed' => false,
                'code' => <<<'PY'
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
from lifelines import KaplanMeierFitter, CoxPHFitter
from lifelines.datasets import load_rossi
from lifelines.statistics import logrank_test

# Rossi : 432 détenus libérés suivis 52 semaines ; arrest = 1 si nouvelle arrestation.
rossi = load_rossi()
print("Part de durées censurées :", round(1 - rossi["arrest"].mean(), 3))

# 1. Courbes de Kaplan-Meier selon l'aide financière (fin = 1).
fig, ax = plt.subplots(figsize=(7, 4.5))
for valeur, nom in [(0, "Sans aide"), (1, "Avec aide")]:
    groupe = rossi[rossi["fin"] == valeur]
    kmf = KaplanMeierFitter(label=nom)
    kmf.fit(groupe["week"], event_observed=groupe["arrest"])
    kmf.plot_survival_function(ax=ax, show_censors=True)
    print(nom, ": survie à 52 semaines =", round(float(kmf.survival_function_at_times(52).iloc[0]), 3))
ax.set_xlabel("Semaines depuis la libération")
ax.set_ylabel("Proportion non réarrêtée")
plt.savefig("analyse-survie-py.png", dpi=110, bbox_inches="tight")

# 2. Test du log-rank : les deux courbes diffèrent-elles ?
aide, sans = rossi[rossi["fin"] == 1], rossi[rossi["fin"] == 0]
lr = logrank_test(aide["week"], sans["week"],
                  event_observed_A=aide["arrest"], event_observed_B=sans["arrest"])
print("Log-rank : khi-deux =", round(lr.test_statistic, 2), ", p =", round(lr.p_value, 4))

# 3. Modèle de Cox avec toutes les variables explicatives.
cph = CoxPHFitter()
cph.fit(rossi, duration_col="week", event_col="arrest")
colonnes = ["exp(coef)", "exp(coef) lower 95%", "exp(coef) upper 95%", "p"]
print(cph.summary[colonnes].round(3))
print("Indice de concordance :", round(cph.concordance_index_, 3))

# 4. Vérifier l'hypothèse des risques proportionnels.
cph.check_assumptions(rossi, p_value_threshold=0.05)
PY,
                'explanations' => [
                    ['title' => 'Importer lifelines', 'explanation' => 'lifelines regroupe les estimateurs de survie (KaplanMeierFitter, CoxPHFitter), les tests (logrank_test) et quelques jeux d’exemple, dont Rossi, installé avec la librairie.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Charger et décrire la censure', 'explanation' => 'week est la durée observée, arrest vaut 1 si l’événement a eu lieu et 0 si l’individu est censuré à 52 semaines. La part de censure est la première chose à regarder : elle dit combien d’information sur les durées est incomplète.', 'line_start' => 8, 'line_end' => 10],
                    ['title' => 'Estimer et tracer Kaplan-Meier', 'explanation' => 'Pour chaque groupe, fit reçoit les durées et l’indicateur d’événement ; les individus censurés sont pris en compte jusqu’à leur sortie. plot_survival_function trace la courbe avec son intervalle de confiance et marque les censures. survival_function_at_times lit la survie estimée à une date précise.', 'line_start' => 12, 'line_end' => 22],
                    ['title' => 'Comparer les courbes', 'explanation' => 'logrank_test compare, à chaque date d’événement, le nombre d’arrestations observé dans chaque groupe à celui attendu si les deux groupes avaient la même survie. Il renvoie une statistique du khi-deux à 1 degré de liberté et sa p-valeur.', 'line_start' => 24, 'line_end' => 28],
                    ['title' => 'Ajuster le modèle de Cox', 'explanation' => 'CoxPHFitter utilise toutes les colonnes autres que la durée et l’événement comme variables explicatives. Le tableau summary contient les rapports de risques exp(coef), leur intervalle à 95 % et la p-valeur. L’indice de concordance mesure la capacité du modèle à classer les individus selon leur durée (0,5 : hasard, 1 : parfait).', 'line_start' => 30, 'line_end' => 35],
                    ['title' => 'Vérifier les risques proportionnels', 'explanation' => 'check_assumptions teste, variable par variable, si l’effet reste constant dans le temps (résidus de Schoenfeld) et affiche des conseils lorsque ce n’est pas le cas : stratifier sur la variable ou ajouter une interaction avec le temps.', 'line_start' => 37, 'line_end' => 38],
                ],
                'parameters' => [
                    ['name' => 'event_observed', 'role' => 'Indicateur d’événement (1) ou de censure (0).', 'effect_if_increased' => 'Sans cet argument, tous les individus sont considérés comme ayant connu l’événement, ce qui sous-estime la survie.', 'starting_value' => 'La colonne d’événement'],
                    ['name' => 'duration_col / event_col', 'role' => 'Noms des colonnes de durée et d’événement pour le modèle de Cox.', 'effect_if_increased' => 'Toutes les autres colonnes deviennent des variables explicatives : retirez celles qui ne doivent pas y être.', 'starting_value' => '"week" / "arrest"'],
                    ['name' => 'penalizer', 'role' => 'Pénalisation des coefficients de CoxPHFitter (non utilisée ici).', 'effect_if_increased' => 'Une pénalisation plus forte stabilise les coefficients quand il y a beaucoup de variables ou peu d’événements.', 'starting_value' => '0, puis 0.01 à 0.1 si nécessaire'],
                    ['name' => 'p_value_threshold', 'role' => 'Seuil sous lequel check_assumptions signale une violation des risques proportionnels.', 'effect_if_increased' => 'Un seuil plus élevé signale plus de variables.', 'starting_value' => '0.05'],
                ],
            ],
            [
                'slug' => 'r-survival',
                'language' => 'r',
                'libraries' => ['survival', 'survminer', 'carData'],
                'target_versions' => ['R 4.4', 'survival 3.7', 'survminer 0.4.9', 'carData 3.0'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(survival)
  library(survminer)
})

# Rossi : 432 détenus libérés suivis 52 semaines ; arrest = 1 si nouvelle arrestation.
data(Rossi, package = "carData")
cat("Part de durées censurées :", round(1 - mean(Rossi$arrest), 3), "\n")

# 1. Kaplan-Meier selon l'aide financière (fin = "no" ou "yes").
km <- survfit(Surv(week, arrest) ~ fin, data = Rossi)
print(summary(km, times = c(13, 26, 52)))
graphique <- ggsurvplot(km, data = Rossi, conf.int = TRUE, risk.table = TRUE,
                        legend.labs = c("Sans aide", "Avec aide"),
                        xlab = "Semaines depuis la libération",
                        ylab = "Proportion non réarrêtée")
png("analyse-survie-r.png", width = 770, height = 640, res = 110)
print(graphique)
invisible(dev.off())

# 2. Test du log-rank.
print(survdiff(Surv(week, arrest) ~ fin, data = Rossi))

# 3. Modèle de Cox.
cox <- coxph(Surv(week, arrest) ~ fin + age + race + wexp + mar + paro + prio,
             data = Rossi)
print(summary(cox))

# 4. Risques proportionnels : test sur les résidus de Schoenfeld.
print(cox.zph(cox))
RCODE,
                'explanations' => [
                    ['title' => 'Charger les packages', 'explanation' => 'survival est le package de référence, livré avec R ; survminer dessine les courbes avec ggplot2.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Charger les données Rossi', 'explanation' => 'Le jeu Rossi est fourni par carData, installé avec le package car. data(…, package = …) le charge sans attacher le package. arrest vaut 1 pour un événement, 0 pour une censure.', 'line_start' => 6, 'line_end' => 8],
                    ['title' => 'Estimer et tracer Kaplan-Meier', 'explanation' => 'Surv(week, arrest) crée l’objet de survie qui associe chaque durée à son statut ; le signe ~ fin demande une courbe par groupe. summary(…, times = …) affiche la survie estimée, son intervalle et le nombre de personnes encore suivies (n.risk) aux dates choisies. ggsurvplot ajoute sous le graphique le tableau des effectifs à risque.', 'line_start' => 10, 'line_end' => 19],
                    ['title' => 'Tester l’écart entre groupes', 'explanation' => 'survdiff réalise le test du log-rank. Le tableau compare les événements observés (Observed) et attendus (Expected) dans chaque groupe, puis donne le khi-deux et la p-valeur.', 'line_start' => 21, 'line_end' => 22],
                    ['title' => 'Ajuster le modèle de Cox', 'explanation' => 'coxph s’écrit comme une régression, avec l’objet Surv à gauche. Dans summary, la colonne exp(coef) donne le rapport de risques, lower .95 et upper .95 son intervalle ; Concordance mesure le pouvoir de classement du modèle.', 'line_start' => 24, 'line_end' => 27],
                    ['title' => 'Vérifier les risques proportionnels', 'explanation' => 'cox.zph teste, pour chaque variable et globalement (GLOBAL), si le rapport de risques varie avec le temps. Une p-valeur inférieure à 0,05 invite à stratifier (strata(variable)) ou à modéliser une interaction avec le temps.', 'line_start' => 29, 'line_end' => 30],
                ],
                'parameters' => [
                    ['name' => 'Surv(time, event)', 'role' => 'Associe la durée et l’indicateur d’événement.', 'effect_if_increased' => 'Pour des données d’entrée tardive, on utilise Surv(debut, fin, evenement).', 'starting_value' => 'Surv(week, arrest)'],
                    ['name' => 'times', 'role' => 'Dates auxquelles summary affiche la survie estimée.', 'effect_if_increased' => 'Des dates plus éloignées reposent sur moins d’individus encore suivis : l’intervalle s’élargit.', 'starting_value' => 'Des dates qui ont un sens métier (3, 6, 12 mois)'],
                    ['name' => 'conf.int / risk.table', 'role' => 'Afficher l’intervalle de confiance et le tableau des effectifs à risque.', 'effect_if_increased' => 'TRUE rend le graphique plus honnête sur l’incertitude en fin de suivi.', 'starting_value' => 'TRUE'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'donnees-spatiales',
        'title' => 'Données spatiales : projections, autocorrélation de Moran et krigeage',
        'level' => 'avance',
        'summary' => 'Projeter des coordonnées GPS en mètres, mesurer l’autocorrélation spatiale avec l’indice de Moran, puis interpoler une variable sur une grille par krigeage.',
        'principle' => 'Une donnée spatiale est associée à un lieu : un point (un logement), une ligne (une route) ou un polygone (une commune). Les coordonnées GPS sont des angles en degrés, pas des distances : avant de calculer des distances ou des voisinages, on projette les points dans un système de coordonnées en mètres adapté à la région (CRS, coordinate reference system ; Lambert-93 en France, Albers pour la Californie). La première loi de la géographie dit que des lieux proches se ressemblent plus que des lieux éloignés : c’est l’autocorrélation spatiale. L’indice de Moran la mesure à partir d’une matrice de poids qui dit qui est voisin de qui : proche de 0 sans structure, positif quand les valeurs semblables se regroupent. Quand une variable est mesurée en quelques points (pollution, teneur d’un sol, prix), le krigeage l’interpole ailleurs : il ajuste d’abord un variogramme, qui décrit comment l’écart entre deux mesures augmente avec la distance, puis calcule pour chaque point de la grille une moyenne pondérée des mesures voisines et une variance d’estimation.',
        'when_to_use' => [
            'Vos observations ont des coordonnées et vous soupçonnez que des lieux proches se ressemblent (prix immobiliers, maladies, pollution).',
            'Vous devez vérifier l’indépendance des résidus d’un modèle sur données géographiques avant de faire confiance à ses tests.',
            'Vous disposez de mesures ponctuelles et voulez produire une carte continue avec son incertitude.',
        ],
        'when_to_avoid' => [
            'Les coordonnées sont en degrés et vous calculez des distances euclidiennes : projetez d’abord, sinon un degré de longitude n’a pas la même longueur partout.',
            'La variable a une forte tendance (nord-sud, distance à la côte) non modélisée : le krigeage ordinaire suppose une moyenne constante, utilisez un krigeage universel ou une régression avec résidus spatiaux.',
            'Les points sont très peu nombreux (moins d’une trentaine) : le variogramme ne peut pas être estimé de façon fiable.',
        ],
        'result_reading' => 'Le nom du CRS affiché doit être celui de la projection Albers de Californie, et les coordonnées des premiers points doivent maintenant être des nombres de l’ordre de centaines de milliers de mètres, et non plus des degrés. L’indice I de Moran se compare à sa valeur attendue sans structure, légèrement négative (-1/(n-1)) : pour la valeur des logements, on attend un I nettement positif, car les quartiers chers sont voisins les uns des autres, avec une p-valeur par permutations égale à la plus petite valeur possible (0,001 avec 999 permutations). En R, moran.test affiche aussi la statistique standardisée et la p-valeur sous hypothèse de normalité. Les paramètres du variogramme se lisent ainsi : la pépite (nugget) est la variabilité à très courte distance (erreur de mesure, micro-variations), le palier la variance totale atteinte au-delà de la portée (range), distance au-delà de laquelle deux points ne se ressemblent plus. Si la portée estimée dépasse la taille de la zone ou si la pépite vaut presque tout le palier, le modèle de variogramme est mal choisi. La grille estimée a 60 × 60 valeurs ; la variance de krigeage est faible près des points mesurés et grande loin d’eux, notamment dans l’océan, que la grille rectangulaire couvre aussi.',
        'report_sentence' => 'La valeur médiane des logements présente une autocorrélation spatiale positive (I de Moran = [0,6], 8 plus proches voisins, p = [0,001] par 999 permutations) ; un variogramme sphérique (portée [x] km, pépite [y]) a servi au krigeage ordinaire.',
        'common_errors' => [
            'Mélanger des couches dans des CRS différents : les points tombent au mauvais endroit ou les jointures spatiales sont vides. Vérifiez le CRS de chaque couche.',
            'Calculer des distances ou des surfaces en degrés au lieu de mètres.',
            'Interpréter l’indice de Moran sans préciser la définition des voisins (k plus proches voisins, distance, contiguïté) : le résultat en dépend.',
            'Kriger avec des points en double à la même position : la matrice du krigeage devient singulière.',
            'Présenter une carte krigée sans la carte de variance associée : les zones loin des mesures paraissent aussi sûres que les autres.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-methodes-avancees', 'objectif-liaison', 'objectif-prevoir', 'etape-explorer', 'etape-entrainer', 'outil-geopandas', 'outil-pysal', 'outil-pykrige', 'outil-sf', 'outil-spdep', 'outil-gstat'],
        'variants' => [
            [
                'slug' => 'python-geopandas-pysal',
                'language' => 'python',
                'libraries' => ['geopandas', 'libpysal', 'esda', 'pykrige', 'pandas', 'numpy'],
                'target_versions' => ['Python 3.12', 'geopandas 1.0', 'libpysal 4.12', 'esda 2.6', 'PyKrige 1.7'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np
import pandas as pd
import geopandas as gpd
from libpysal.weights import KNN
from esda.moran import Moran
from pykrige.ok import OrdinaryKriging

# 1. Points géographiques : 800 quartiers californiens, sans doublon de position.
logements = pd.read_csv("logements_californie.csv")
logements = logements.drop_duplicates(["longitude", "latitude"]).sample(800, random_state=42)
points = gpd.GeoDataFrame(
    logements,
    geometry=gpd.points_from_xy(logements["longitude"], logements["latitude"]),
    crs="EPSG:4326",  # longitude et latitude en degrés (GPS)
)

# 2. Projection en mètres (Albers Californie) pour des distances justes.
points = points.to_crs("EPSG:3310")
print(points.crs.name)
print(points.geometry.head(3))

# 3. Autocorrélation spatiale : indice de Moran sur la valeur des logements.
w = KNN.from_dataframe(points, k=8)
w.transform = "r"
np.random.seed(42)  # permutations reproductibles
moran = Moran(points["valeur_mediane"].to_numpy(), w, permutations=999)
print("I de Moran :", round(moran.I, 3), "; attendu sans structure :", round(moran.EI, 4))
print("p-valeur par permutations :", moran.p_sim)

# 4. Krigeage ordinaire sur une grille (coordonnées en kilomètres).
x = points.geometry.x.to_numpy() / 1000
y = points.geometry.y.to_numpy() / 1000
krigeage = OrdinaryKriging(x, y, points["valeur_mediane"].to_numpy(),
                           variogram_model="spherical", nlags=15)
print("Palier partiel, portée (km), pépite :", np.round(krigeage.variogram_model_parameters, 3))
grille_x = np.linspace(x.min(), x.max(), 60)
grille_y = np.linspace(y.min(), y.max(), 60)
estimation, variance = krigeage.execute("grid", grille_x, grille_y)
print("Grille :", estimation.shape, "; variance de krigeage max :", round(float(variance.max()), 3))
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'geopandas ajoute à pandas une colonne de géométries et la gestion des projections. PySAL est découpé en modules : libpysal construit les matrices de voisinage, esda calcule les statistiques d’autocorrélation. PyKrige réalise le krigeage.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Créer les points', 'explanation' => 'On retire les quartiers qui partagent exactement la même position (ils rendraient le krigeage impossible), puis on en tire 800 pour garder des calculs rapides. points_from_xy crée un point par ligne, longitude d’abord. EPSG:4326 est le code du système GPS en degrés.', 'line_start' => 8, 'line_end' => 15],
                    ['title' => 'Projeter en mètres', 'explanation' => 'to_crs recalcule les coordonnées dans la projection EPSG:3310 (California Albers), en mètres. En France métropolitaine, on utiliserait EPSG:2154 (Lambert-93).', 'line_start' => 17, 'line_end' => 20],
                    ['title' => 'Calculer l’indice de Moran', 'explanation' => 'KNN relie chaque quartier à ses 8 plus proches voisins. transform = "r" standardise les poids par ligne : chaque voisin compte pour 1/8. Moran calcule l’indice, sa valeur attendue sans structure (EI) et une p-valeur obtenue en permutant 999 fois les valeurs entre les lieux (p_sim).', 'line_start' => 22, 'line_end' => 28],
                    ['title' => 'Kriger sur une grille', 'explanation' => 'Les coordonnées sont passées en kilomètres pour des paramètres lisibles. OrdinaryKriging calcule le variogramme empirique en 15 classes de distance et y ajuste un modèle sphérique, dont il stocke palier partiel, portée et pépite. execute("grid", …) estime la valeur en chaque nœud d’une grille de 60 × 60 et renvoie aussi la variance de krigeage.', 'line_start' => 30, 'line_end' => 39],
                ],
                'parameters' => [
                    ['name' => 'crs / to_crs', 'role' => 'Système de coordonnées des données et projection cible.', 'effect_if_increased' => 'Une projection inadaptée à la région déforme distances et surfaces.', 'starting_value' => 'EPSG:4326 en entrée, projection locale en mètres pour les calculs'],
                    ['name' => 'k (KNN)', 'role' => 'Nombre de voisins de chaque point dans la matrice de poids.', 'effect_if_increased' => 'Plus de voisins lisse la mesure et capte des structures à plus grande échelle.', 'starting_value' => '4 à 8'],
                    ['name' => 'permutations', 'role' => 'Nombre de permutations pour la p-valeur de Moran.', 'effect_if_increased' => 'Plus de permutations permet des p-valeurs plus petites et plus précises.', 'starting_value' => '999'],
                    ['name' => 'variogram_model', 'role' => 'Forme du modèle de variogramme ajusté.', 'effect_if_increased' => '"exponential" ou "gaussian" changent la façon dont la ressemblance décroît avec la distance ; comparez-les visuellement.', 'starting_value' => '"spherical"'],
                    ['name' => 'nlags', 'role' => 'Nombre de classes de distance du variogramme empirique.', 'effect_if_increased' => 'Plus de classes donne plus de détail mais moins de paires par classe.', 'starting_value' => '10 à 15'],
                ],
            ],
            [
                'slug' => 'r-sf-spdep-gstat',
                'language' => 'r',
                'libraries' => ['sf', 'spdep', 'gstat'],
                'target_versions' => ['R 4.4', 'sf 1.0', 'spdep 1.3', 'gstat 2.1'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(sf)
  library(spdep)
  library(gstat)
})

# 1. Points géographiques : 800 quartiers, sans doublon de position.
set.seed(42)
logements <- read.csv("logements_californie.csv")
logements <- logements[!duplicated(logements[, c("longitude", "latitude")]), ]
logements <- logements[sample(nrow(logements), 800), ]
points <- st_as_sf(logements, coords = c("longitude", "latitude"), crs = 4326)

# 2. Projection en mètres (Albers Californie, EPSG:3310).
points <- st_transform(points, 3310)
print(st_crs(points)$Name)

# 3. Indice de Moran avec les 8 plus proches voisins.
voisins <- knn2nb(knearneigh(st_coordinates(points), k = 8))
poids <- nb2listw(voisins, style = "W")
print(moran.test(points$valeur_mediane, poids))
print(moran.mc(points$valeur_mediane, poids, nsim = 999))

# 4. Variogramme empirique et modèle sphérique ajusté.
vario <- variogram(valeur_mediane ~ 1, points)
modele_vario <- fit.variogram(vario, vgm(psill = 1, model = "Sph", range = 1e5, nugget = 0.3))
print(modele_vario)

# 5. Krigeage ordinaire sur une grille de 60 x 60 points.
grille <- st_sf(geometry = st_make_grid(points, n = c(60, 60), what = "centers"))
carte <- krige(valeur_mediane ~ 1, points, newdata = grille, model = modele_vario)
print(summary(carte$var1.pred))
print(summary(carte$var1.var))
RCODE,
                'explanations' => [
                    ['title' => 'Charger les packages', 'explanation' => 'sf gère les objets géographiques et les projections, spdep les voisinages et l’autocorrélation, gstat les variogrammes et le krigeage.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Créer les points', 'explanation' => 'duplicated retire les positions répétées, sample tire 800 quartiers. st_as_sf transforme le tableau en objet spatial : les deux colonnes de coordonnées deviennent une géométrie, et crs = 4326 indique qu’elles sont en degrés.', 'line_start' => 7, 'line_end' => 12],
                    ['title' => 'Projeter', 'explanation' => 'st_transform recalcule les coordonnées en mètres dans la projection Albers de Californie. st_crs(points)$Name affiche son nom pour vérification.', 'line_start' => 14, 'line_end' => 16],
                    ['title' => 'Tester l’autocorrélation', 'explanation' => 'knearneigh trouve les 8 plus proches voisins et knn2nb les met au format de spdep. nb2listw crée les poids, standardisés par ligne (style = "W"). moran.test donne l’indice et une p-valeur sous hypothèse de normalité ; moran.mc donne une p-valeur par permutations, plus robuste.', 'line_start' => 18, 'line_end' => 22],
                    ['title' => 'Ajuster le variogramme', 'explanation' => 'variogram calcule la demi-variance moyenne des écarts entre paires de points, par classe de distance. vgm fournit des valeurs de départ (palier partiel, modèle sphérique, portée de 100 km, pépite), que fit.variogram ajuste aux points du variogramme empirique.', 'line_start' => 24, 'line_end' => 27],
                    ['title' => 'Kriger', 'explanation' => 'st_make_grid crée une grille de 60 × 60 centres de cellules couvrant l’étendue des points. krige renvoie pour chaque centre la valeur estimée (var1.pred) et la variance de krigeage (var1.var), dont on affiche les résumés.', 'line_start' => 29, 'line_end' => 33],
                ],
                'parameters' => [
                    ['name' => 'k (knearneigh)', 'role' => 'Nombre de voisins par point.', 'effect_if_increased' => 'Plus de voisins capte une structure plus large et rend l’indice plus stable.', 'starting_value' => '8'],
                    ['name' => 'style', 'role' => 'Normalisation des poids spatiaux.', 'effect_if_increased' => '"B" (binaire) donne plus de poids aux points qui ont beaucoup de voisins.', 'starting_value' => '"W"'],
                    ['name' => 'vgm(psill, model, range, nugget)', 'role' => 'Modèle de variogramme et valeurs de départ de l’ajustement.', 'effect_if_increased' => 'Des valeurs de départ très éloignées peuvent empêcher fit.variogram de converger.', 'starting_value' => 'Lire les ordres de grandeur sur plot(vario)'],
                    ['name' => 'n (st_make_grid)', 'role' => 'Nombre de cellules de la grille dans chaque direction.', 'effect_if_increased' => 'Une grille plus fine donne une carte plus détaillée et un calcul plus long.', 'starting_value' => 'c(60, 60)'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'graphes-reseaux',
        'title' => 'Graphes et réseaux : centralité et détection de communautés',
        'level' => 'avance',
        'summary' => 'Représenter des relations sous forme de graphe, mesurer l’importance des sommets (degré, intermédiarité, PageRank) et détecter des communautés avec l’algorithme de Louvain.',
        'principle' => 'Un graphe décrit des relations : des sommets (personnes, pages web, aéroports) reliés par des arêtes (amitiés, liens, vols). Les arêtes peuvent être orientées (A suit B) et pondérées (nombre de messages). Plusieurs mesures de centralité répondent à la question « qui est important » de façons différentes : le degré compte les relations directes, l’intermédiarité (betweenness) mesure combien de plus courts chemins passent par un sommet, la proximité (closeness) dit à quel point un sommet est près de tous les autres, la centralité de vecteur propre et le PageRank donnent du poids aux sommets reliés à d’autres sommets importants. Une communauté est un groupe de sommets plus reliés entre eux qu’avec le reste du graphe ; l’algorithme de Louvain cherche la partition qui maximise la modularité, qui compare la densité de liens internes à celle d’un graphe aléatoire de mêmes degrés. L’exemple utilise le club de karaté de Zachary : 34 membres d’un club qui s’est scindé en deux après un conflit entre l’instructeur (sommet 0, ou 1 en R) et le président (sommet 33, ou 34 en R).',
        'when_to_use' => [
            'Vos données décrivent des relations entre entités : réseau social, transactions, citations, co-achats, infrastructures.',
            'Vous cherchez les acteurs clés d’un réseau (influenceurs, points de passage obligés, fournisseurs critiques).',
            'Vous voulez découvrir des groupes à partir des liens plutôt qu’à partir de variables décrivant chaque individu.',
        ],
        'when_to_avoid' => [
            'Les liens sont mal mesurés ou très incomplets (réseau échantillonné) : les centralités y sont très sensibles.',
            'Le graphe compte des centaines de millions d’arêtes : NetworkX et igraph en mémoire ne suffisent plus, il faut des outils distribués.',
            'Vous voulez prédire une variable à partir des liens : les réseaux de neurones sur graphes ou des variables de centralité dans un modèle supervisé sont plus adaptés.',
        ],
        'result_reading' => 'Les premières lignes confirment la taille du graphe : 34 sommets et 78 arêtes, pour une densité faible (environ 0,14). Le tableau des centralités, trié par intermédiarité, doit faire apparaître en tête les deux chefs de file (0 et 33 en Python, 1 et 34 en R), qui servent de pont entre de nombreux membres. Les colonnes ne sont pas sur la même échelle : comparez les rangs plutôt que les valeurs, et notez que NetworkX et igraph ne normalisent pas tous les indices de la même façon (la centralité de vecteur propre vaut 1 au maximum dans igraph). La détection de communautés donne en général 3 ou 4 groupes, avec une modularité autour de 0,4 : au-delà de 0,3, la structure en communautés est nette. La dernière sortie compare les communautés trouvées aux deux clubs issus de la scission réelle : chaque communauté doit être composée presque entièrement de membres d’un seul club. Si la composition change d’une exécution à l’autre, c’est que Louvain dépend de l’ordre de parcours des sommets : fixez la graine et vérifiez la stabilité.',
        'report_sentence' => null,
        'common_errors' => [
            'Ignorer l’orientation ou les poids des arêtes alors qu’ils portent l’information (un graphe de transactions n’est pas symétrique).',
            'Comparer des centralités calculées par deux logiciels sans vérifier leur normalisation.',
            'Interpréter une partition de Louvain comme la seule vraie : l’algorithme est aléatoire et la modularité a plusieurs maxima proches ; comparez plusieurs graines et résolutions.',
            'Oublier les sommets isolés ou les composantes séparées, qui faussent les mesures de proximité.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-graphes', 'domaine-methodes-avancees', 'objectif-segmentation', 'objectif-decrire', 'etape-explorer', 'outil-networkx', 'outil-pandas', 'outil-igraph'],
        'variants' => [
            [
                'slug' => 'python-networkx',
                'language' => 'python',
                'libraries' => ['networkx', 'pandas'],
                'target_versions' => ['Python 3.12', 'NetworkX 3.4', 'pandas 2.2'],
                'executed' => false,
                'code' => <<<'PY'
import networkx as nx
import pandas as pd
from networkx.algorithms import community

# Club de karaté de Zachary : 34 membres, 78 liens d'amitié.
G = nx.karate_club_graph()
print(G.number_of_nodes(), "sommets,", G.number_of_edges(), "arêtes")
print("Densité :", round(nx.density(G), 3))

# 1. Cinq mesures de centralité (graphe traité sans pondération).
centralites = pd.DataFrame({
    "degre": nx.degree_centrality(G),
    "intermediarite": nx.betweenness_centrality(G),
    "proximite": nx.closeness_centrality(G),
    "vecteur_propre": nx.eigenvector_centrality(G, max_iter=1000),
    "pagerank": nx.pagerank(G, alpha=0.85, weight=None),
})
print(centralites.sort_values("intermediarite", ascending=False).head(5).round(3))

# 2. Communautés par l'algorithme de Louvain (maximisation de la modularité).
communautes = community.louvain_communities(G, weight=None, resolution=1.0, seed=42)
print("Nombre de communautés :", len(communautes))
for i, membres in enumerate(communautes):
    print("Communauté", i, ":", sorted(membres))
print("Modularité :", round(community.modularity(G, communautes, weight=None), 3))

# 3. Confronter aux deux clubs issus de la scission réelle (attribut "club").
for i, membres in enumerate(communautes):
    clubs = pd.Series([G.nodes[m]["club"] for m in membres]).value_counts()
    print("Communauté", i, ":", clubs.to_dict())
PY,
                'explanations' => [
                    ['title' => 'Importer NetworkX', 'explanation' => 'NetworkX représente un graphe comme un dictionnaire de sommets et d’arêtes, avec de nombreux algorithmes prêts à l’emploi ; le sous-module community regroupe la détection de communautés.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Charger et décrire le graphe', 'explanation' => 'karate_club_graph est fourni avec NetworkX. La densité est la part des arêtes possibles qui existent réellement : elle est faible dans la plupart des réseaux réels.', 'line_start' => 5, 'line_end' => 8],
                    ['title' => 'Calculer les centralités', 'explanation' => 'Chaque fonction renvoie un dictionnaire sommet : valeur ; le DataFrame les aligne en colonnes. Les versions récentes de NetworkX stockent un poids sur chaque arête de ce graphe : weight=None l’ignore pour PageRank, afin de comparer avec igraph. max_iter laisse plus d’itérations à la méthode de la puissance du vecteur propre. alpha est le facteur d’amortissement de PageRank.', 'line_start' => 10, 'line_end' => 18],
                    ['title' => 'Détecter les communautés', 'explanation' => 'louvain_communities renvoie une liste d’ensembles de sommets. resolution règle la taille des communautés et seed fixe l’ordre aléatoire de parcours. modularity mesure la qualité de la partition.', 'line_start' => 20, 'line_end' => 25],
                    ['title' => 'Valider avec la vérité connue', 'explanation' => 'Chaque sommet porte un attribut club (Mr. Hi ou Officer), le club rejoint après la scission. On compte, dans chaque communauté, les membres de chaque club. Cette validation n’est possible que parce que ce graphe d’école a une vérité connue.', 'line_start' => 27, 'line_end' => 30],
                ],
                'parameters' => [
                    ['name' => 'resolution', 'role' => 'Paramètre de résolution de la modularité.', 'effect_if_increased' => 'Une valeur plus grande produit des communautés plus nombreuses et plus petites.', 'starting_value' => '1.0'],
                    ['name' => 'seed', 'role' => 'Graine de l’ordre aléatoire de Louvain.', 'effect_if_increased' => 'Changer la graine permet de tester la stabilité de la partition.', 'starting_value' => '42'],
                    ['name' => 'alpha (PageRank)', 'role' => 'Probabilité de suivre un lien plutôt que de sauter au hasard.', 'effect_if_increased' => 'Plus proche de 1, PageRank dépend davantage de la structure du graphe.', 'starting_value' => '0.85'],
                    ['name' => 'weight', 'role' => 'Nom de l’attribut d’arête utilisé comme poids, ou None.', 'effect_if_increased' => 'Avec des poids, les liens forts comptent davantage dans les communautés et le PageRank.', 'starting_value' => 'None pour un graphe non pondéré'],
                ],
            ],
            [
                'slug' => 'r-igraph',
                'language' => 'r',
                'libraries' => ['igraph'],
                'target_versions' => ['R 4.4', 'igraph 2.1'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(igraph))

# Club de karaté de Zachary (sommets numérotés de 1 à 34).
g <- make_graph("Zachary")
cat(vcount(g), "sommets,", ecount(g), "arêtes\n")
cat("Densité :", round(edge_density(g), 3), "\n")

# 1. Mesures de centralité.
centralites <- data.frame(
  sommet = seq_len(vcount(g)),
  degre = degree(g, normalized = TRUE),
  intermediarite = betweenness(g, normalized = TRUE),
  proximite = closeness(g, normalized = TRUE),
  vecteur_propre = eigen_centrality(g)$vector,
  pagerank = page_rank(g, damping = 0.85)$vector
)
print(head(centralites[order(-centralites$intermediarite), ], 5), digits = 3, row.names = FALSE)

# 2. Communautés par l'algorithme de Louvain.
set.seed(42)
communautes <- cluster_louvain(g, resolution = 1)
cat("Nombre de communautés :", length(communautes), "\n")
print(communities(communautes))
cat("Modularité :", round(modularity(communautes), 3), "\n")

# 3. Graphique : couleur selon la communauté, taille selon l'intermédiarité.
png("graphes-reseaux-r.png", width = 770, height = 640, res = 110)
plot(communautes, g, vertex.size = 6 + 40 * centralites$intermediarite,
     vertex.label.cex = 0.7, main = "Deux chefs de file au centre de communautés distinctes")
invisible(dev.off())
RCODE,
                'explanations' => [
                    ['title' => 'Charger igraph', 'explanation' => 'igraph est écrit en C : il est beaucoup plus rapide que NetworkX sur les grands graphes. Il existe aussi pour Python (python-igraph).', 'line_start' => 1, 'line_end' => 1],
                    ['title' => 'Charger et décrire le graphe', 'explanation' => 'make_graph("Zachary") construit le graphe d’après sa description intégrée à igraph. vcount et ecount comptent sommets et arêtes, edge_density calcule la densité.', 'line_start' => 3, 'line_end' => 6],
                    ['title' => 'Calculer les centralités', 'explanation' => 'normalized = TRUE ramène degré, intermédiarité et proximité entre 0 et 1. eigen_centrality et page_rank renvoient une liste dont l’élément vector contient les scores ; damping est le facteur d’amortissement. Le tableau est trié par intermédiarité décroissante.', 'line_start' => 8, 'line_end' => 17],
                    ['title' => 'Détecter les communautés', 'explanation' => 'cluster_louvain renvoie un objet de communautés ; communities en donne la liste des membres et modularity la modularité de la partition. set.seed rend le résultat reproductible.', 'line_start' => 19, 'line_end' => 24],
                    ['title' => 'Dessiner le réseau', 'explanation' => 'plot appliqué à un objet de communautés colore les sommets par groupe et entoure chaque communauté. La taille des sommets augmente avec leur intermédiarité, ce qui fait ressortir les ponts du réseau.', 'line_start' => 26, 'line_end' => 30],
                ],
                'parameters' => [
                    ['name' => 'normalized', 'role' => 'Ramène les centralités sur une échelle comparable entre graphes.', 'effect_if_increased' => 'FALSE donne les valeurs brutes (nombre de voisins, nombre de chemins).', 'starting_value' => 'TRUE'],
                    ['name' => 'resolution', 'role' => 'Résolution de la modularité pour Louvain.', 'effect_if_increased' => 'Une valeur plus grande crée plus de petites communautés.', 'starting_value' => '1'],
                    ['name' => 'damping', 'role' => 'Facteur d’amortissement de PageRank.', 'effect_if_increased' => 'Plus proche de 1, le score dépend davantage des liens.', 'starting_value' => '0.85'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'systemes-recommandation',
        'title' => 'Systèmes de recommandation : filtrage collaboratif et factorisation',
        'level' => 'avance',
        'summary' => 'Prédire les notes manquantes d’une matrice utilisateurs × articles par filtrage collaboratif, factorisation de matrice ou similarité de contenu, puis évaluer les recommandations.',
        'principle' => 'Un système de recommandation part d’une matrice très creuse : une ligne par utilisateur, une colonne par article (film, produit), et une note ou un achat dans une petite partie des cases. Le filtrage collaboratif utilisateur-utilisateur prédit la note d’un utilisateur à partir des notes d’utilisateurs qui lui ressemblent (similarité cosinus sur les notes centrées) ; la version article-article compare les colonnes. La factorisation de matrice suppose que chaque utilisateur et chaque article sont décrits par quelques facteurs latents (goût pour l’action, pour les comédies…) ; elle cherche ces vecteurs pour que leur produit reproduise les notes connues, avec une pénalisation contre le surapprentissage. L’approche par contenu compare les caractéristiques des articles (genres, mots-clés) au profil construit à partir de ce que l’utilisateur a aimé : elle fonctionne pour un article nouveau, sans aucune note. On évalue soit l’erreur sur des notes cachées (RMSE), soit la qualité des listes proposées (précision, rappel). Toute méthode doit battre une référence simple, comme la moyenne de chaque article ou les articles les plus populaires.',
        'when_to_use' => [
            'Vous avez un historique d’interactions entre utilisateurs et articles et voulez proposer à chacun ce qu’il n’a pas encore vu.',
            'Le catalogue est trop grand pour être parcouru, et la personnalisation apporte une valeur mesurable (clics, ventes).',
            'Vous avez des descriptions d’articles exploitables pour traiter les nouveaux articles (démarrage à froid).',
        ],
        'when_to_avoid' => [
            'Il y a très peu d’interactions par utilisateur : le filtrage collaboratif ne fait pas mieux que la popularité.',
            'Les recommandations ont des conséquences importantes (santé, crédit, emploi) sans contrôle humain ni explication possible.',
            'Les données sont implicites (clics, achats) et traitées comme des notes : il faut des méthodes dédiées (ALS implicite, librairie implicit), car l’absence de clic n’est pas une note basse.',
        ],
        'result_reading' => 'En Python, chaque ligne de RMSE mesure l’erreur moyenne sur les notes cachées, sur l’échelle de 1 à 5 : plus elle est faible, mieux c’est. La référence (moyenne par film) fixe le niveau à battre ; la factorisation de matrice doit faire nettement mieux, puisque les notes ont été simulées à partir de 3 facteurs latents. Le filtrage collaboratif se situe en général entre les deux sur des données aussi creuses. Les deux listes de 5 numéros de films sont les recommandations pour l’utilisateur 0, parmi les films qu’il n’a pas notés ; la liste par contenu repose ici sur des genres tirés au hasard et sert seulement à illustrer le calcul. En R, l’objet MovieLense filtré affiche ses dimensions et le nombre de notes ; le tableau d’erreurs donne RMSE, MSE et MAE pour chaque méthode : POPULAR sert de référence. Les listes affichent des titres de films. Le tableau final donne, pour 5 et 10 recommandations, la précision (part des films recommandés réellement bien notés) et le rappel (part des films bien notés retrouvés) : des valeurs faibles en absolu sont normales, seule la comparaison entre méthodes compte.',
        'report_sentence' => null,
        'common_errors' => [
            'Évaluer sur les notes ayant servi à l’entraînement : cachez une partie des notes de chaque utilisateur de test.',
            'Ne pas comparer à une référence simple (popularité, moyenne par article), souvent difficile à battre.',
            'Oublier de centrer les notes par utilisateur : certains notent toujours haut, d’autres toujours bas.',
            'Recommander des articles déjà vus ou achetés : excluez-les avant de trier les scores.',
            'Optimiser seulement la précision : sans diversité ni nouveauté, le système enferme les utilisateurs dans ce qu’ils connaissent déjà.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-methodes-avancees', 'domaine-machine-learning', 'objectif-prevoir', 'etape-entrainer', 'etape-evaluer', 'outil-numpy', 'outil-recommenderlab'],
        'variants' => [
            [
                'slug' => 'python-numpy',
                'language' => 'python',
                'libraries' => ['numpy'],
                'target_versions' => ['Python 3.12', 'NumPy 2.1'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np

# Notes simulées de 1 à 5 : 200 utilisateurs, 50 films, goûts latents en 3 dimensions.
rng = np.random.default_rng(42)
n_u, n_f = 200, 50
notes = np.clip(np.round(3 + rng.normal(0, 1, (n_u, 3)) @ rng.normal(0, 0.7, (3, n_f))), 1, 5)
observe = rng.random((n_u, n_f)) < 0.2            # 80 % des notes sont inconnues
test = observe & (rng.random((n_u, n_f)) < 0.2)   # 20 % des notes connues mises de côté
train = np.where(observe & ~test, notes, np.nan)
masque = ~np.isnan(train)

def rmse(prediction):
    return round(float(np.sqrt(np.mean((prediction[test] - notes[test]) ** 2))), 3)

# 1. Référence : la moyenne de chaque film.
moy_film = np.nanmean(train, axis=0)
print("RMSE moyenne par film :", rmse(np.tile(moy_film, (n_u, 1))))

# 2. Filtrage collaboratif utilisateur-utilisateur (cosinus sur notes centrées).
moy_u = np.nanmean(train, axis=1, keepdims=True)
centre = np.nan_to_num(train - moy_u)
unit = centre / (np.linalg.norm(centre, axis=1, keepdims=True) + 1e-9)
sim = unit @ unit.T
np.fill_diagonal(sim, 0)
pred_cf = moy_u + (sim @ centre) / (np.abs(sim) @ masque + 1e-9)
print("RMSE filtrage collaboratif :", rmse(pred_cf))

# 3. Factorisation de matrice (k facteurs latents), descente de gradient stochastique.
k, pas, reg = 3, 0.01, 0.05
P, Q = rng.normal(0, 0.1, (n_u, k)), rng.normal(0, 0.1, (n_f, k))
mu = np.nanmean(train)
lignes, colonnes = np.where(masque)
for epoque in range(100):
    for j in rng.permutation(lignes.size):
        u, i = lignes[j], colonnes[j]
        e = train[u, i] - mu - P[u] @ Q[i]
        P[u], Q[i] = P[u] + pas * (e * Q[i] - reg * P[u]), Q[i] + pas * (e * P[u] - reg * Q[i])
print("RMSE factorisation :", rmse(mu + P @ Q.T))

# 4. Par contenu (genres simulés) et par factorisation : 5 films non vus pour l'utilisateur 0.
genres = rng.binomial(1, 0.3, (n_f, 6))
profil = (train[0, masque[0]] - moy_u[0]) @ genres[masque[0]]
score = genres @ profil / (np.linalg.norm(genres, axis=1) * np.linalg.norm(profil) + 1e-9)
print("Par contenu :", np.argsort(np.where(masque[0], -np.inf, score))[::-1][:5])
print("Par factorisation :", np.argsort(np.where(masque[0], -np.inf, P[0] @ Q.T))[::-1][:5])
PY,
                'explanations' => [
                    ['title' => 'Simuler une matrice de notes creuse', 'explanation' => 'Les notes viennent du produit de goûts d’utilisateurs et de profils de films en 3 dimensions, arrondies entre 1 et 5. Seules 20 % des cases sont observées ; parmi elles, 20 % sont cachées pour le test. train contient NaN partout où la note est inconnue du modèle, et masque vaut True là où elle est connue.', 'line_start' => 1, 'line_end' => 10],
                    ['title' => 'Mesurer l’erreur', 'explanation' => 'rmse compare les prédictions aux vraies notes, uniquement dans les cases de test : la racine de l’erreur quadratique moyenne s’exprime en points de note.', 'line_start' => 12, 'line_end' => 13],
                    ['title' => 'Établir une référence', 'explanation' => 'nanmean calcule la moyenne de chaque film en ignorant les cases vides ; tile la recopie pour tous les utilisateurs. Toute méthode plus complexe doit faire mieux.', 'line_start' => 15, 'line_end' => 17],
                    ['title' => 'Filtrage collaboratif', 'explanation' => 'Les notes sont centrées par utilisateur, et les cases vides mises à 0. Après normalisation des lignes, le produit matriciel donne la similarité cosinus entre utilisateurs. La note prédite est la moyenne de l’utilisateur plus la moyenne des écarts de ses semblables, pondérée par la similarité et divisée par la somme des similarités des utilisateurs qui ont noté le film.', 'line_start' => 19, 'line_end' => 26],
                    ['title' => 'Factorisation de matrice', 'explanation' => 'Chaque utilisateur u reçoit un vecteur P[u] et chaque film i un vecteur Q[i] de k facteurs. Pour chaque note connue, prise dans un ordre aléatoire, on calcule l’erreur e et l’on corrige les deux vecteurs dans le sens qui la réduit, avec une pénalisation reg qui empêche les valeurs de grossir. La note prédite est la moyenne globale mu plus le produit scalaire P[u] · Q[i].', 'line_start' => 28, 'line_end' => 38],
                    ['title' => 'Recommander', 'explanation' => 'Le profil de l’utilisateur 0 additionne les genres des films qu’il a notés, pondérés par son écart à sa moyenne ; le score par contenu est la similarité cosinus entre ce profil et chaque film. Les films déjà notés reçoivent -inf pour ne jamais être proposés ; argsort trie et l’on garde les 5 meilleurs.', 'line_start' => 40, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'k', 'role' => 'Nombre de facteurs latents de la factorisation.', 'effect_if_increased' => 'Plus de facteurs capte des goûts plus fins mais surapprend sur des données creuses.', 'starting_value' => '10 à 50 sur de vraies données, 3 ici'],
                    ['name' => 'reg', 'role' => 'Pénalisation L2 des vecteurs latents.', 'effect_if_increased' => 'Une pénalisation plus forte réduit le surapprentissage mais tire les prédictions vers la moyenne.', 'starting_value' => '0.02 à 0.1'],
                    ['name' => 'pas', 'role' => 'Taux d’apprentissage de la descente de gradient.', 'effect_if_increased' => 'Trop grand, l’erreur diverge ; trop petit, il faut beaucoup d’époques.', 'starting_value' => '0.005 à 0.01'],
                    ['name' => 'Nombre d’époques', 'role' => 'Nombre de passages sur toutes les notes connues.', 'effect_if_increased' => 'Plus d’époques réduit l’erreur d’entraînement ; surveillez l’erreur de test pour vous arrêter à temps.', 'starting_value' => '50 à 100'],
                ],
            ],
            [
                'slug' => 'r-recommenderlab',
                'language' => 'r',
                'libraries' => ['recommenderlab'],
                'target_versions' => ['R 4.4', 'recommenderlab 1.0'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(recommenderlab))
set.seed(42)

# MovieLense : 943 utilisateurs, 1664 films, notes de 1 à 5 (fourni avec le package).
data(MovieLense)
notes <- MovieLense[, colCounts(MovieLense) >= 50]
notes <- notes[rowCounts(notes) >= 30, ]
print(notes)

# Chaque utilisateur de test garde 10 notes connues ; les autres sont à prédire.
schema <- evaluationScheme(notes, method = "split", train = 0.8, given = 10, goodRating = 4)
apprentissage <- getData(schema, "train")
modeles <- list(
  populaire = Recommender(apprentissage, method = "POPULAR"),
  ubcf = Recommender(apprentissage, method = "UBCF", parameter = list(method = "cosine", nn = 30)),
  ibcf = Recommender(apprentissage, method = "IBCF", parameter = list(k = 30)),
  svd = Recommender(apprentissage, method = "SVD", parameter = list(k = 10))
)

# Erreur de prédiction des notes cachées (RMSE, MSE, MAE).
erreurs <- t(sapply(modeles, function(m) {
  prediction <- predict(m, getData(schema, "known"), type = "ratings")
  calcPredictionAccuracy(prediction, getData(schema, "unknown"))
}))
print(round(erreurs, 3))

# Listes de 5 recommandations pour deux utilisateurs de test.
top <- predict(modeles$svd, getData(schema, "known")[1:2], n = 5)
print(as(top, "list"))

# Qualité des listes : précision et rappel pour 5 et 10 recommandations.
resultats <- evaluate(schema, method = list(
  populaire = list(name = "POPULAR", param = NULL),
  ubcf = list(name = "UBCF", param = list(nn = 30))
), type = "topNList", n = c(5, 10), progress = FALSE)
print(lapply(avg(resultats), round, 3))
RCODE,
                'explanations' => [
                    ['title' => 'Charger recommenderlab', 'explanation' => 'recommenderlab fournit une classe de matrice de notes creuse (realRatingMatrix), plusieurs algorithmes et un cadre d’évaluation commun.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Charger et filtrer les données', 'explanation' => 'MovieLense est un extrait du jeu MovieLens 100k fourni avec le package. On garde les films notés au moins 50 fois, puis les utilisateurs ayant au moins 30 notes sur ces films : les algorithmes ont besoin d’assez d’information par ligne et par colonne.', 'line_start' => 4, 'line_end' => 8],
                    ['title' => 'Préparer l’évaluation et entraîner', 'explanation' => 'evaluationScheme met 80 % des utilisateurs en apprentissage. Pour chaque utilisateur de test, 10 notes sont données au modèle (known) et les autres cachées (unknown). goodRating = 4 définit une « bonne » note pour la précision et le rappel. Quatre méthodes sont entraînées : popularité (référence), filtrage collaboratif utilisateur (UBCF) et article (IBCF), décomposition SVD.', 'line_start' => 10, 'line_end' => 18],
                    ['title' => 'Comparer les erreurs de prédiction', 'explanation' => 'Pour chaque modèle, predict avec type = "ratings" prédit les notes manquantes, puis calcPredictionAccuracy les compare aux notes cachées. sapply assemble les résultats et t les met une méthode par ligne.', 'line_start' => 20, 'line_end' => 25],
                    ['title' => 'Produire des listes', 'explanation' => 'Avec n = 5, predict renvoie les 5 films non vus les mieux classés pour chaque utilisateur ; as(…, "list") les affiche sous forme de titres.', 'line_start' => 27, 'line_end' => 29],
                    ['title' => 'Évaluer les listes', 'explanation' => 'evaluate entraîne et teste chaque méthode avec le même schéma, pour des listes de 5 et 10 films. avg fait la moyenne des matrices de confusion : on y lit notamment precision et recall (TPR).', 'line_start' => 31, 'line_end' => 36],
                ],
                'parameters' => [
                    ['name' => 'given', 'role' => 'Nombre de notes connues fournies pour chaque utilisateur de test.', 'effect_if_increased' => 'Plus de notes connues améliore les prédictions, mais demande d’exclure les utilisateurs qui en ont moins.', 'starting_value' => '10'],
                    ['name' => 'nn (UBCF)', 'role' => 'Nombre de voisins utilisés pour prédire.', 'effect_if_increased' => 'Plus de voisins lisse les prédictions et les rapproche de la popularité.', 'starting_value' => '25 à 50'],
                    ['name' => 'k (SVD, IBCF)', 'role' => 'Nombre de facteurs pour SVD, nombre d’articles similaires gardés pour IBCF.', 'effect_if_increased' => 'Plus grand, le modèle est plus riche mais plus lent et peut surapprendre.', 'starting_value' => '10 pour SVD, 30 pour IBCF'],
                    ['name' => 'goodRating', 'role' => 'Seuil à partir duquel une note est considérée comme une réussite.', 'effect_if_increased' => 'Un seuil plus haut rend précision et rappel plus exigeants.', 'starting_value' => '4'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'apprentissage-renforcement',
        'title' => 'Apprentissage par renforcement : Q-learning et policy gradient',
        'level' => 'avance',
        'summary' => 'Faire apprendre un agent par essais et erreurs dans un environnement Gymnasium : Q-learning tabulaire sur FrozenLake, puis policy gradient (REINFORCE) sur CartPole.',
        'principle' => 'En apprentissage par renforcement, un agent agit dans un environnement : à chaque pas, il observe un état, choisit une action, reçoit une récompense et passe à un nouvel état. Il n’y a pas de bonne réponse étiquetée : l’agent doit découvrir, par essais et erreurs, la politique (règle qui associe une action à chaque état) qui maximise la somme des récompenses futures, actualisées par un facteur gamma. Le Q-learning apprend une table Q(état, action), qui estime cette somme si l’on joue l’action puis la meilleure politique ; après chaque pas, la valeur est rapprochée de « récompense + gamma × meilleure valeur de l’état suivant » (équation de Bellman). Il faut équilibrer exploration (essayer des actions au hasard) et exploitation (jouer la meilleure action connue) : la stratégie epsilon-gloutonne joue au hasard avec une probabilité epsilon qui diminue au fil de l’apprentissage. Les méthodes de policy gradient apprennent directement une politique probabiliste paramétrée : après chaque épisode, elles augmentent la probabilité des actions suivies de bons retours. Gymnasium fournit des environnements standard pour tester ces algorithmes.',
        'when_to_use' => [
            'Le problème est une suite de décisions dont les conséquences se révèlent plus tard (jeu, robotique, gestion de stock, réglage de paramètres).',
            'Vous disposez d’un simulateur fiable où l’agent peut se tromper des milliers de fois sans coût réel.',
            'Une récompense chiffrée traduit fidèlement l’objectif recherché.',
        ],
        'when_to_avoid' => [
            'Vous avez des exemples étiquetés de bonnes décisions : l’apprentissage supervisé est plus simple et plus stable.',
            'Les erreurs pendant l’apprentissage coûtent cher ou sont dangereuses et aucun simulateur n’existe.',
            'La décision est unique et sans effet sur la suite (choisir une publicité à afficher) : un bandit manchot ou un test A/B suffit.',
        ],
        'result_reading' => 'Pour le Q-learning, le taux de réussite est la proportion des 1000 épisodes de test où l’agent atteint le cadeau. Sur le lac glissant, l’agent ne contrôle pas complètement ses déplacements : même la politique optimale échoue souvent, et un taux de l’ordre de 0,7 à 0,8 est un bon résultat, alors qu’une politique au hasard réussit environ une fois sur cent. La grille 4 × 4 donne la meilleure action par case ; les cases trous et la case d’arrivée n’ont jamais été mises à jour et affichent l’action 0 et une valeur de 0. La seconde grille montre la valeur estimée de chaque case, qui doit augmenter en se rapprochant de l’arrivée. Pour REINFORCE, la durée moyenne des épisodes doit croître au fil des blocs de 200 épisodes, de l’ordre de 20 pas au début (bâton qui tombe vite) vers plusieurs centaines ; le maximum est 500 pas. Une progression irrégulière, avec des rechutes, est normale pour cette méthode à forte variance. Si la durée reste près de 20, vérifiez le signe de la mise à jour et le taux d’apprentissage.',
        'report_sentence' => null,
        'common_errors' => [
            'Évaluer la politique avec l’exploration encore active : mesurez la performance avec la politique gloutonne, sans actions au hasard.',
            'Confondre fin d’épisode par échec (terminated) et par limite de temps (truncated) : seule la première annule la valeur future.',
            'Définir une récompense que l’agent peut maximiser sans atteindre l’objectif réel (reward hacking).',
            'Conclure sur une seule graine : les résultats varient beaucoup d’une exécution à l’autre, comparez plusieurs graines.',
            'Utiliser un Q-learning tabulaire sur un espace d’états continu ou immense : il faut une approximation (réseau de neurones, deep Q-learning).',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-methodes-avancees', 'domaine-machine-learning', 'objectif-optimiser', 'etape-entrainer', 'outil-gymnasium', 'outil-numpy'],
        'variants' => [
            [
                'slug' => 'python-gymnasium',
                'language' => 'python',
                'libraries' => ['gymnasium', 'numpy'],
                'target_versions' => ['Python 3.12', 'Gymnasium 1.0', 'NumPy 2.1'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np
import gymnasium as gym

# Lac gelé 4 x 4 et glissant : atteindre le cadeau sans tomber dans un trou.
env = gym.make("FrozenLake-v1", map_name="4x4", is_slippery=True)
rng = np.random.default_rng(42)
Q = np.zeros((env.observation_space.n, env.action_space.n))   # 16 états x 4 actions
alpha, gamma, epsilon = 0.1, 0.99, 1.0

# Apprentissage : 20 000 épisodes, exploration epsilon-gloutonne décroissante.
for episode in range(20_000):
    etat, _ = env.reset(seed=42 if episode == 0 else None)
    fini = False
    while not fini:
        if rng.random() < epsilon:
            action = int(rng.integers(env.action_space.n))   # explorer
        else:
            action = int(np.argmax(Q[etat]))                 # exploiter
        suivant, recompense, termine, tronque, _ = env.step(action)
        # Mise à jour du Q-learning (équation de Bellman).
        cible = recompense + gamma * np.max(Q[suivant]) * (not termine)
        Q[etat, action] += alpha * (cible - Q[etat, action])
        etat, fini = suivant, termine or tronque
    epsilon = max(0.05, epsilon * 0.9997)

# Évaluation de la politique apprise, sans exploration.
reussites = 0
for episode in range(1000):
    etat, _ = env.reset()
    fini = False
    while not fini:
        etat, recompense, termine, tronque, _ = env.step(int(np.argmax(Q[etat])))
        fini = termine or tronque
    reussites += recompense
print("Taux de réussite :", reussites / 1000)

# Politique : meilleure action par case (0 gauche, 1 bas, 2 droite, 3 haut).
print(np.argmax(Q, axis=1).reshape(4, 4))
print(np.round(Q.max(axis=1).reshape(4, 4), 2))
env.close()
PY,
                'explanations' => [
                    ['title' => 'Importer Gymnasium', 'explanation' => 'Gymnasium est la suite maintenue de la librairie OpenAI Gym : chaque environnement expose reset (nouvel épisode) et step (jouer une action).', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Créer l’environnement et la table Q', 'explanation' => 'FrozenLake a 16 états (les cases) et 4 actions. Avec is_slippery=True, l’agent ne va dans la direction voulue qu’une fois sur trois. La table Q, initialisée à zéro, contient une valeur par couple état-action. alpha est le taux d’apprentissage, gamma le facteur d’actualisation, epsilon la probabilité d’explorer.', 'line_start' => 4, 'line_end' => 8],
                    ['title' => 'Apprendre par essais et erreurs', 'explanation' => 'Chaque épisode commence par reset (la graine n’est fixée qu’au premier). L’agent explore avec la probabilité epsilon, sinon joue l’action de plus grande valeur. step renvoie le nouvel état, la récompense (1 seulement à l’arrivée) et deux indicateurs de fin : termine (trou ou arrivée) et tronque (limite de pas). La cible de Bellman ajoute la valeur future seulement si l’épisode n’est pas terminé ; la valeur Q est déplacée d’une fraction alpha vers cette cible. epsilon décroît après chaque épisode, sans descendre sous 0,05.', 'line_start' => 10, 'line_end' => 24],
                    ['title' => 'Évaluer sans exploration', 'explanation' => 'On rejoue 1000 épisodes en choisissant toujours la meilleure action selon Q. La somme des récompenses compte les arrivées, d’où le taux de réussite.', 'line_start' => 26, 'line_end' => 35],
                    ['title' => 'Afficher la politique', 'explanation' => 'argmax sur chaque ligne de Q donne l’action choisie dans chaque case ; reshape(4, 4) la remet sous forme de plateau. La seconde grille montre la valeur estimée de chaque case.', 'line_start' => 37, 'line_end' => 40],
                ],
                'parameters' => [
                    ['name' => 'alpha', 'role' => 'Taux d’apprentissage : part de l’écart à la cible corrigée à chaque pas.', 'effect_if_increased' => 'Un apprentissage plus rapide mais plus instable, surtout dans un environnement aléatoire.', 'starting_value' => '0.1'],
                    ['name' => 'gamma', 'role' => 'Facteur d’actualisation des récompenses futures.', 'effect_if_increased' => 'Plus proche de 1, l’agent planifie à plus long terme.', 'starting_value' => '0.99'],
                    ['name' => 'epsilon et sa décroissance', 'role' => 'Probabilité d’explorer et vitesse à laquelle elle diminue.', 'effect_if_increased' => 'Une décroissance trop rapide fige l’agent sur une politique médiocre ; trop lente, il apprend lentement.', 'starting_value' => '1.0, multiplié par 0.9997 par épisode, minimum 0.05'],
                    ['name' => 'Nombre d’épisodes', 'role' => 'Durée de l’apprentissage.', 'effect_if_increased' => 'Plus d’épisodes affinent la table Q, avec des gains de plus en plus faibles.', 'starting_value' => '20 000'],
                ],
            ],
            [
                'slug' => 'python-gymnasium-reinforce',
                'language' => 'python',
                'libraries' => ['gymnasium', 'numpy'],
                'target_versions' => ['Python 3.12', 'Gymnasium 1.0', 'NumPy 2.1'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np
import gymnasium as gym

# CartPole : garder un bâton en équilibre (récompense +1 par pas, 500 pas au plus).
env = gym.make("CartPole-v1")
rng = np.random.default_rng(42)
theta = np.zeros((4, 2))          # politique linéaire : 4 observations x 2 actions
pas, gamma = 0.01, 0.99

def politique(etat):
    logits = etat @ theta
    probas = np.exp(logits - logits.max())
    return probas / probas.sum()

durees = []
for episode in range(1000):
    etat, _ = env.reset(seed=42 if episode == 0 else None)
    gradients, recompenses, fini = [], [], False
    while not fini:
        probas = politique(etat)
        action = rng.choice(2, p=probas)
        # Gradient du log de la probabilité de l'action choisie (softmax linéaire).
        gradients.append(np.outer(etat, np.eye(2)[action] - probas))
        etat, recompense, termine, tronque, _ = env.step(action)
        recompenses.append(recompense)
        fini = termine or tronque
    # Retours actualisés, calculés de la fin vers le début de l'épisode.
    retours = np.zeros(len(recompenses))
    cumul = 0.0
    for t in reversed(range(len(recompenses))):
        cumul = recompenses[t] + gamma * cumul
        retours[t] = cumul
    retours = (retours - retours.mean()) / (retours.std() + 1e-9)   # ligne de base
    # Montée de gradient : renforcer les actions suivies de bons retours.
    for grad, retour in zip(gradients, retours):
        theta += pas * grad * retour
    durees.append(len(recompenses))

for debut in range(0, 1000, 200):
    print(f"Épisodes {debut} à {debut + 199} : durée moyenne {np.mean(durees[debut:debut + 200]):.1f}")
env.close()
PY,
                'explanations' => [
                    ['title' => 'Importer', 'explanation' => 'Même base que le Q-learning : Gymnasium pour l’environnement, NumPy pour la politique. Aucun réseau de neurones n’est nécessaire pour ce petit problème.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Environnement et paramètres de la politique', 'explanation' => 'CartPole renvoie 4 nombres continus (position et vitesse du chariot, angle et vitesse du bâton) ; une table Q est impossible. La politique est une matrice theta de 4 × 2 : chaque action reçoit un score linéaire.', 'line_start' => 4, 'line_end' => 8],
                    ['title' => 'Une politique probabiliste', 'explanation' => 'La fonction softmax transforme les deux scores en probabilités qui somment à 1. Soustraire le maximum évite les dépassements numériques de l’exponentielle.', 'line_start' => 10, 'line_end' => 13],
                    ['title' => 'Jouer un épisode', 'explanation' => 'L’action est tirée selon les probabilités de la politique, ce qui assure l’exploration. Pour une politique softmax linéaire, le gradient du logarithme de la probabilité de l’action jouée vaut le produit extérieur de l’état et de (indicateur de l’action moins probabilités) : on le mémorise à chaque pas, avec la récompense.', 'line_start' => 15, 'line_end' => 26],
                    ['title' => 'Mettre à jour la politique', 'explanation' => 'Le retour de chaque pas est la somme actualisée des récompenses qui suivent. On le standardise, ce qui joue le rôle d’une ligne de base et réduit la variance. Chaque gradient est ensuite multiplié par son retour : les actions suivies de bons retours deviennent plus probables, les autres moins. La durée de l’épisode est conservée pour suivre les progrès.', 'line_start' => 27, 'line_end' => 37],
                    ['title' => 'Suivre l’apprentissage', 'explanation' => 'On affiche la durée moyenne des épisodes par blocs de 200 : elle doit augmenter. close libère l’environnement.', 'line_start' => 39, 'line_end' => 41],
                ],
                'parameters' => [
                    ['name' => 'pas', 'role' => 'Taux d’apprentissage de la montée de gradient.', 'effect_if_increased' => 'Trop grand, la politique oscille ou s’effondre ; trop petit, l’apprentissage est très lent.', 'starting_value' => '0.01'],
                    ['name' => 'gamma', 'role' => 'Facteur d’actualisation des récompenses.', 'effect_if_increased' => 'Plus proche de 1, les actions sont jugées sur des conséquences plus lointaines.', 'starting_value' => '0.99'],
                    ['name' => 'Standardisation des retours', 'role' => 'Ligne de base qui centre et réduit les retours.', 'effect_if_increased' => 'Sans elle, toutes les actions sont renforcées (récompenses positives) et la variance est forte.', 'starting_value' => 'Toujours activée'],
                    ['name' => 'Nombre d’épisodes', 'role' => 'Durée de l’apprentissage.', 'effect_if_increased' => 'Plus d’épisodes permet d’approcher les 500 pas, avec des rechutes possibles.', 'starting_value' => '1000'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'statistique-enquete',
        'title' => 'Statistique d’enquête : plan de sondage, pondération et redressement',
        'level' => 'avance',
        'summary' => 'Estimer une moyenne à partir d’une enquête en tenant compte du plan de sondage (strates, grappes, poids), puis redresser les poids par post-stratification ou calage.',
        'principle' => 'Une enquête par sondage n’interroge pas un échantillon tiré comme des boules dans une urne. On découpe souvent la population en strates (régions) et l’on tire d’abord des grappes (communes), puis des ménages dans chaque grappe. Chaque répondant reçoit un poids de sondage, l’inverse de sa probabilité d’avoir été tiré : il « représente » ce nombre de personnes de la population. Ignorer ces poids biaise les moyennes ; ignorer les strates et les grappes fausse les erreurs-types, en général en les sous-estimant, car les ménages d’une même commune se ressemblent. L’effet de plan (deff) mesure ce gain ou cette perte de précision par rapport à un tirage aléatoire simple. Comme certaines catégories répondent plus que d’autres, on redresse ensuite les poids pour que l’échantillon pondéré retrouve des totaux connus par ailleurs (recensement) : la post-stratification ajuste sur une variable croisée, le calage sur marges (raking) ajuste successivement sur plusieurs variables. La variance des estimations est calculée par linéarisation de Taylor ou par réplications.',
        'when_to_use' => [
            'Vos données viennent d’une enquête avec un plan de sondage documenté (strates, grappes, poids) : enquêtes de la statistique publique, baromètres, sondages.',
            'Certaines catégories sont sur- ou sous-représentées parmi les répondants et vous connaissez leur poids réel dans la population.',
            'Vous devez publier des estimations de population (moyennes, totaux, proportions) avec une marge d’erreur correcte.',
        ],
        'when_to_avoid' => [
            'Les données ne proviennent pas d’un tirage probabiliste (panel volontaire en ligne) : les poids ne corrigent alors qu’une partie du biais, et les marges d’erreur classiques n’ont plus de fondement.',
            'Les variables de redressement ne sont pas liées à la non-réponse ni à la variable étudiée : le redressement ajoute de la variance sans réduire le biais.',
            'Vous cherchez un effet causal ou une relation entre variables dans un modèle bien spécifié : les poids sont alors discutés, et un modèle non pondéré avec les variables du plan peut suffire.',
        ],
        'result_reading' => 'La moyenne non pondérée sert seulement de point de comparaison : comme les femmes, aux revenus simulés plus faibles, sont surreprésentées et que les régions ont des poids différents, elle s’écarte de la moyenne pondérée. L’estimation de Taylor affiche la moyenne pondérée, son erreur-type, l’intervalle de confiance à 95 % et le coefficient de variation. En R, l’option deff = TRUE affiche l’effet de plan : une valeur supérieure à 1 signifie que le tirage par grappes fait perdre de la précision par rapport à un tirage simple de même taille (ici, à cause de l’effet commune simulé). Après post-stratification, les sommes de poids par sexe doivent être exactement égales aux effectifs de la population (25 500 et 24 500) et la moyenne doit monter, puisque les hommes, sous-représentés, gagnent du poids. Après calage, le résumé des poids montre leur dispersion : un rapport très grand entre le plus grand et le plus petit poids (au-delà de 10 environ) signale un redressement trop fort, qui augmente la variance. Les estimations par sexe se lisent comme des moyennes dans chaque sous-population, avec leur propre erreur-type.',
        'report_sentence' => 'Le revenu moyen estimé est de [2 000] euros (erreur-type [e], IC à 95 % [a ; b]), calculé avec les poids de sondage redressés par post-stratification sur le sexe et une variance par linéarisation tenant compte de la stratification par région et du tirage des communes (effet de plan [1,8]).',
        'common_errors' => [
            'Calculer des moyennes et des tests sans les poids, comme si l’échantillon était tiré au hasard simple.',
            'Utiliser les poids mais ignorer strates et grappes : la moyenne est juste mais les intervalles de confiance sont trop étroits.',
            'Analyser un sous-groupe en supprimant les autres lignes avant de déclarer le plan : utilisez subset ou domain sur le plan complet, sinon la variance est fausse.',
            'Redresser sur des marges incohérentes entre elles (totaux différents selon la variable) : le calage ne converge pas ou produit des poids extrêmes.',
            'Oublier nest = TRUE en R quand les numéros de grappes recommencent dans chaque strate.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-methodes-avancees', 'domaine-statistique', 'objectif-decrire', 'etape-preparer', 'etape-interpreter', 'outil-samplics', 'outil-pandas', 'outil-survey'],
        'variants' => [
            [
                'slug' => 'python-samplics',
                'language' => 'python',
                'libraries' => ['samplics', 'pandas', 'numpy'],
                'target_versions' => ['Python 3.12', 'samplics 0.4', 'pandas 2.2', 'NumPy 2.1'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np
import pandas as pd
from samplics.estimation import TaylorEstimator
from samplics.utils.types import PopParam
from samplics.weighting import SampleWeight

# Plan simulé : 3 strates (régions), 10 communes tirées par strate, 20 ménages par commune.
rng = np.random.default_rng(42)
strate = np.repeat(["Nord", "Centre", "Sud"], 200)
commune = np.repeat(np.arange(30), 20)
poids = np.repeat([50.0, 120.0, 80.0], 200)   # inverse de la probabilité d'inclusion
sexe = rng.choice(["F", "H"], size=600, p=[0.65, 0.35])   # les femmes ont plus répondu
effet_commune = rng.normal(0, 150, 30)[commune]
effet_region = np.select([strate == "Nord", strate == "Sud"], [200, -100], 0)
revenu = 1800 + 300 * (sexe == "H") + effet_region + effet_commune + rng.normal(0, 400, 600)
enquete = pd.DataFrame({"strate": strate, "commune": commune, "poids": poids,
                        "sexe": sexe, "revenu": revenu})

# 1. Moyenne naïve, puis moyenne pondérée avec une variance qui respecte le plan.
print("Moyenne non pondérée :", round(enquete["revenu"].mean(), 1))
estimation = TaylorEstimator(PopParam.mean)
estimation.estimate(y=enquete["revenu"], samp_weight=enquete["poids"],
                    stratum=enquete["strate"], psu=enquete["commune"])
print(estimation)

# 2. Post-stratification : effectifs connus par sexe (recensement).
population = {"F": 25_500, "H": 24_500}
enquete["poids_ps"] = SampleWeight().poststratify(
    samp_weight=enquete["poids"], control=population, domain=enquete["sexe"])
print(enquete.groupby("sexe")[["poids", "poids_ps"]].sum().round(0))

# 3. Estimations finales avec les poids redressés, globale puis par sexe.
redressee = TaylorEstimator(PopParam.mean)
redressee.estimate(y=enquete["revenu"], samp_weight=enquete["poids_ps"],
                   stratum=enquete["strate"], psu=enquete["commune"])
print(redressee)
par_sexe = TaylorEstimator(PopParam.mean)
par_sexe.estimate(y=enquete["revenu"], samp_weight=enquete["poids_ps"], stratum=enquete["strate"],
                  psu=enquete["commune"], domain=enquete["sexe"])
print(par_sexe)
PY,
                'explanations' => [
                    ['title' => 'Importer samplics', 'explanation' => 'samplics fournit l’estimation par linéarisation de Taylor (TaylorEstimator) et les méthodes de pondération (SampleWeight). PopParam désigne le paramètre de population à estimer : moyenne, total, proportion ou ratio.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Simuler une enquête', 'explanation' => 'Les 600 ménages viennent de 30 communes, 10 par région. Le poids de chaque ménage dépend de sa région : un ménage du Centre représente 120 ménages de la population. Les femmes sont surreprésentées (65 %) et les hommes ont un revenu simulé plus élevé, ce qui crée un biais à corriger. effet_commune fait se ressembler les ménages d’une même commune.', 'line_start' => 7, 'line_end' => 17],
                    ['title' => 'Estimer en respectant le plan', 'explanation' => 'samp_weight apporte les poids, stratum les strates et psu (primary sampling unit, unité primaire) les grappes. L’affichage donne la moyenne pondérée, son erreur-type, l’intervalle de confiance et le coefficient de variation.', 'line_start' => 19, 'line_end' => 24],
                    ['title' => 'Post-stratifier', 'explanation' => 'poststratify multiplie les poids de chaque catégorie de sexe par un facteur, pour que leur somme égale l’effectif connu. Le groupby compare les totaux avant et après.', 'line_start' => 26, 'line_end' => 30],
                    ['title' => 'Estimer avec les poids redressés', 'explanation' => 'On refait l’estimation avec poids_ps, puis par sous-population grâce à domain : la variance de chaque domaine est calculée sur le plan complet, comme il se doit.', 'line_start' => 32, 'line_end' => 40],
                ],
                'parameters' => [
                    ['name' => 'samp_weight', 'role' => 'Poids de sondage de chaque répondant.', 'effect_if_increased' => 'Un répondant de plus grand poids pèse davantage dans les estimations.', 'starting_value' => 'Les poids fournis avec l’enquête'],
                    ['name' => 'stratum / psu', 'role' => 'Strates et unités primaires du plan, utilisées pour la variance.', 'effect_if_increased' => 'Les omettre donne en général des erreurs-types trop petites.', 'starting_value' => 'Les variables de plan documentées'],
                    ['name' => 'control', 'role' => 'Totaux de population pour la post-stratification.', 'effect_if_increased' => 'Des totaux très éloignés de l’échantillon pondéré produisent des facteurs de correction forts.', 'starting_value' => 'Effectifs du recensement'],
                    ['name' => 'domain', 'role' => 'Variable définissant les sous-populations estimées séparément.', 'effect_if_increased' => 'Des domaines plus fins donnent des estimations moins précises.', 'starting_value' => 'Sexe, région, tranche d’âge'],
                ],
            ],
            [
                'slug' => 'r-survey',
                'language' => 'r',
                'libraries' => ['survey'],
                'target_versions' => ['R 4.4', 'survey 4.4'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(survey))
set.seed(42)

# Plan simulé : 3 strates, 10 communes par strate, 20 ménages par commune.
n <- 600
enquete <- data.frame(
  strate = rep(c("Nord", "Centre", "Sud"), each = 200),
  commune = rep(1:30, each = 20),
  poids = rep(c(50, 120, 80), each = 200),
  sexe = sample(c("F", "H"), n, replace = TRUE, prob = c(0.65, 0.35)),
  age = sample(c("moins de 50 ans", "50 ans et plus"), n, replace = TRUE, prob = c(0.4, 0.6))
)
effet_commune <- rnorm(30, 0, 150)[enquete$commune]
enquete$revenu <- 1800 + 300 * (enquete$sexe == "H") + 150 * (enquete$age == "50 ans et plus") +
  effet_commune + rnorm(n, 0, 400)

# 1. Déclarer le plan de sondage, puis estimer.
plan <- svydesign(ids = ~commune, strata = ~strate, weights = ~poids, data = enquete, nest = TRUE)
cat("Moyenne non pondérée :", round(mean(enquete$revenu), 1), "\n")
moyenne <- svymean(~revenu, plan, deff = TRUE)
print(moyenne)
print(confint(moyenne))

# 2. Post-stratification sur le sexe.
pop_sexe <- data.frame(sexe = c("F", "H"), Freq = c(25500, 24500))
plan_ps <- postStratify(plan, ~sexe, pop_sexe)
print(svymean(~revenu, plan_ps))

# 3. Calage sur deux marges (raking) : sexe et âge.
pop_age <- data.frame(age = c("moins de 50 ans", "50 ans et plus"), Freq = c(27000, 23000))
plan_cale <- rake(plan, list(~sexe, ~age), list(pop_sexe, pop_age))
print(svymean(~revenu, plan_cale))
print(svyby(~revenu, ~sexe, plan_cale, svymean))
print(summary(weights(plan_cale)))
RCODE,
                'explanations' => [
                    ['title' => 'Charger survey', 'explanation' => 'survey (Thomas Lumley) est la référence en R pour les données d’enquête : toutes les analyses passent par un objet « plan » qui mémorise poids, strates et grappes.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Simuler l’enquête', 'explanation' => 'Même construction qu’en Python, avec en plus une variable d’âge pour le calage sur deux marges. Les 50 ans et plus, surreprésentés ici, ont un revenu simulé plus élevé.', 'line_start' => 4, 'line_end' => 15],
                    ['title' => 'Déclarer le plan et estimer', 'explanation' => 'svydesign reçoit les grappes (ids), les strates et les poids ; nest = TRUE précise que les numéros de communes sont emboîtés dans les strates. svymean calcule la moyenne pondérée et son erreur-type par linéarisation ; deff = TRUE ajoute l’effet de plan. confint donne l’intervalle à 95 %.', 'line_start' => 17, 'line_end' => 22],
                    ['title' => 'Post-stratifier', 'explanation' => 'postStratify reçoit la formule de la variable de redressement et un tableau des effectifs de population, dont la colonne doit s’appeler Freq. Le plan renvoyé contient les poids ajustés et en tient compte dans la variance.', 'line_start' => 24, 'line_end' => 27],
                    ['title' => 'Caler sur plusieurs marges', 'explanation' => 'rake ajuste les poids alternativement sur le sexe puis sur l’âge jusqu’à respecter les deux marges à la fois (méthode itérative du raking ratio). svyby estime la moyenne dans chaque catégorie de sexe ; summary(weights()) montre la dispersion des poids calés.', 'line_start' => 29, 'line_end' => 34],
                ],
                'parameters' => [
                    ['name' => 'ids / strata / weights', 'role' => 'Description du plan : grappes, strates et poids.', 'effect_if_increased' => 'ids = ~1 déclarerait un tirage sans grappes, avec des erreurs-types plus petites et fausses ici.', 'starting_value' => '~commune, ~strate, ~poids'],
                    ['name' => 'nest', 'role' => 'Indique que les identifiants de grappes recommencent dans chaque strate.', 'effect_if_increased' => 'Sans lui, deux communes de même numéro dans deux strates seraient fusionnées.', 'starting_value' => 'TRUE'],
                    ['name' => 'deff', 'role' => 'Demande l’effet de plan.', 'effect_if_increased' => 'Une valeur plus grande que 1 indique une perte de précision due au plan.', 'starting_value' => 'TRUE pour décrire le plan'],
                    ['name' => 'Marges de calage', 'role' => 'Totaux de population par modalité, pour chaque variable de calage.', 'effect_if_increased' => 'Ajouter des variables corrige mieux la non-réponse mais disperse davantage les poids.', 'starting_value' => '2 à 4 variables bien connues (sexe, âge, région)'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'analyse-differentielle-omique',
        'title' => 'Biostatistique et données omiques : analyse différentielle en grande dimension',
        'level' => 'avance',
        'summary' => 'Tester des milliers de gènes à la fois entre deux conditions, contrôler le taux de fausses découvertes (FDR) et lire un volcano plot, avec limma en R et statsmodels en Python.',
        'principle' => 'Les données omiques (transcriptomique, protéomique, métabolomique) mesurent des milliers de variables sur quelques dizaines d’échantillons : c’est la grande dimension, où le nombre de variables dépasse largement le nombre d’observations. L’analyse différentielle cherche les gènes dont l’expression diffère entre deux conditions (témoin et traité). On réalise un test par gène, ce qui pose deux problèmes. D’abord, avec 5000 tests au seuil de 5 %, environ 250 gènes sortiraient significatifs par hasard : il faut corriger pour les tests multiples. La correction de Bonferroni contrôle le risque d’avoir au moins un faux positif ; elle est très sévère. La procédure de Benjamini-Hochberg contrôle plutôt le FDR (false discovery rate), la proportion attendue de faux positifs parmi les gènes retenus : c’est le standard en omique. Ensuite, avec 3 à 6 échantillons par groupe, la variance de chaque gène est mal estimée ; limma emprunte de l’information à tous les gènes (approche bayésienne empirique) pour modérer ces variances, ce qui rend les tests plus stables. Pour des comptages bruts de RNA-seq, on utilise DESeq2 ou edgeR, qui modélisent les comptes par une loi binomiale négative.',
        'when_to_use' => [
            'Vous comparez deux conditions ou plus sur des milliers de variables mesurées en parallèle (gènes, protéines, métabolites).',
            'Vous voulez une liste de candidats à valider, avec une proportion de faux positifs maîtrisée.',
            'Vos données sont des intensités ou des expressions déjà normalisées en log2 (puces, ou RNA-seq transformé avec voom).',
        ],
        'when_to_avoid' => [
            'Vous avez des comptages bruts de séquençage : utilisez DESeq2, edgeR ou limma-voom plutôt qu’un test t sur les comptes.',
            'Les échantillons ont été traités en plusieurs lots (batch) confondus avec la condition : aucun test ne peut séparer l’effet du lot de celui du traitement.',
            'Vous cherchez à prédire la condition à partir des gènes : c’est un problème de classification en grande dimension (régression pénalisée), pas de tests.',
        ],
        'result_reading' => 'Sans correction, le nombre de gènes à p < 0,05 doit être proche de 200 vrais effets plus environ 5 % des 4800 autres, soit plusieurs centaines dont beaucoup de faux positifs. Bonferroni en retient beaucoup moins, avec presque aucun faux positif mais en manquant des vrais effets. Benjamini-Hochberg se place entre les deux. Le tableau des 10 premiers gènes donne le log2 fold change (une valeur de 1,5 signifie une expression multipliée par 2^1,5, environ 2,8), la statistique t, la p-valeur brute et la p-valeur ajustée ; dans la simulation, la colonne vrai permet de vérifier qu’il s’agit bien de gènes modifiés. La ligne des fausses découvertes compare le nombre de gènes retenus par erreur au total retenu : la proportion doit rester de l’ordre de 5 % ou moins, c’est ce que garantit le FDR en moyenne. En R, topTable affiche logFC, AveExpr, t modéré, P.Value, adj.P.Val et B (log-odds d’expression différentielle) ; decideTests compte les gènes significatifs à la hausse (Up) et à la baisse (Down). Sur le volcano plot, les gènes retenus forment les deux « ailes » en haut à gauche et à droite.',
        'report_sentence' => 'Parmi les [5000] gènes testés (modèle linéaire avec variances modérées, limma), [190] sont différentiellement exprimés entre traités et témoins au seuil de FDR de 5 % (Benjamini-Hochberg), dont [95] surexprimés et [95] sous-exprimés ; les log2 fold changes vont de [-2] à [2].',
        'common_errors' => [
            'Retenir les gènes à p < 0,05 sans correction : la liste contient alors une majorité de faux positifs.',
            'Interpréter une p-valeur ajustée par Benjamini-Hochberg comme la probabilité qu’un gène donné soit un faux positif : le FDR porte sur l’ensemble de la liste.',
            'Ignorer l’ampleur de l’effet : avec beaucoup d’échantillons, de très petits log2 fold changes deviennent significatifs ; combinez seuil de FDR et seuil d’effet.',
            'Filtrer les gènes en regardant la différence entre groupes avant le test : le filtrage doit être indépendant de la condition (expression moyenne, variance globale).',
            'Oublier les effets de lot et la normalisation entre échantillons avant l’analyse.',
        ],
        'program_part' => $partie,
        'visualization' => 'hypothesis-test',
        'taxonomies' => ['domaine-methodes-avancees', 'domaine-statistique', 'objectif-comparer-groupes', 'etape-evaluer', 'etape-interpreter', 'outil-statsmodels', 'outil-scipy', 'outil-limma'],
        'variants' => [
            [
                'slug' => 'python-statsmodels',
                'language' => 'python',
                'libraries' => ['statsmodels', 'scipy', 'pandas', 'numpy', 'matplotlib'],
                'target_versions' => ['Python 3.12', 'statsmodels 0.14', 'SciPy 1.14', 'pandas 2.2', 'matplotlib 3.9'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np
import pandas as pd
from scipy import stats
from statsmodels.stats.multitest import multipletests
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt

# Expressions simulées (log2) : 5000 gènes, 6 témoins puis 6 traités ;
# 200 gènes vraiment différents (décalage de 1,5 en log2, soit un facteur 2,8).
rng = np.random.default_rng(42)
n_genes = 5000
expr = rng.normal(8, 1, (n_genes, 12))
vrais = rng.choice(n_genes, 200, replace=False)
expr[vrais, 6:] += rng.choice([-1.5, 1.5], (200, 1))
temoin, traite = expr[:, :6], expr[:, 6:]

# 1. Un test t par gène (calcul vectorisé sur les lignes).
t, p = stats.ttest_ind(traite, temoin, axis=1)
log2fc = traite.mean(axis=1) - temoin.mean(axis=1)

# 2. Corrections : Bonferroni (au moins un faux positif) et Benjamini-Hochberg (FDR).
bonf = multipletests(p, alpha=0.05, method="bonferroni")[0]
rejet_bh, p_adj, _, _ = multipletests(p, alpha=0.05, method="fdr_bh")
print("p < 0,05 sans correction :", int((p < 0.05).sum()))
print("Bonferroni :", int(bonf.sum()), "; FDR 5 % (BH) :", int(rejet_bh.sum()))

# 3. Tableau des gènes, du plus significatif au moins significatif.
resultats = pd.DataFrame({"gene": [f"G{i:04d}" for i in range(n_genes)], "log2FC": log2fc,
                          "t": t, "p": p, "p_adj": p_adj, "vrai": np.isin(np.arange(n_genes), vrais)})
resultats = resultats.sort_values("p")
print(resultats.head(10).round(4).to_string(index=False))

# 4. Fausses découvertes réellement présentes parmi les gènes retenus.
retenus = resultats[resultats["p_adj"] < 0.05]
print("Fausses découvertes :", int((~retenus["vrai"]).sum()), "sur", len(retenus))

# 5. Volcano plot : effet en abscisse, significativité en ordonnée.
fig, ax = plt.subplots(figsize=(7, 4.5))
ax.scatter(log2fc, -np.log10(p), s=4, c=np.where(rejet_bh, "#c2410c", "#64748b"))
ax.set_xlabel("log2 fold change (traité moins témoin)")
ax.set_ylabel("-log10(p)")
ax.set_title("Les gènes retenus (FDR 5 %) forment les deux ailes du volcan")
plt.savefig("analyse-differentielle-omique-py.png", dpi=110, bbox_inches="tight")
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'SciPy réalise les tests t, statsmodels les corrections pour tests multiples, matplotlib le volcano plot.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Simuler une matrice d’expression', 'explanation' => 'Chaque ligne est un gène, chaque colonne un échantillon. 200 gènes choisis au hasard reçoivent un décalage de plus ou moins 1,5 chez les traités. Connaître les vrais gènes permet de mesurer les fausses découvertes.', 'line_start' => 9, 'line_end' => 16],
                    ['title' => 'Tester chaque gène', 'explanation' => 'Avec axis=1, ttest_ind compare les deux groupes ligne par ligne et renvoie 5000 statistiques et p-valeurs d’un coup. Le log2 fold change est la différence des moyennes en échelle log2.', 'line_start' => 18, 'line_end' => 20],
                    ['title' => 'Corriger pour les tests multiples', 'explanation' => 'multipletests renvoie, dans l’ordre, les décisions de rejet, les p-valeurs ajustées et deux seuils corrigés que l’on ignore. On compare les nombres de gènes retenus sans correction, avec Bonferroni et avec Benjamini-Hochberg.', 'line_start' => 22, 'line_end' => 26],
                    ['title' => 'Construire le tableau de résultats', 'explanation' => 'Le DataFrame réunit identifiant, effet, statistique, p-valeurs brute et ajustée, et l’indicateur du vrai statut (disponible seulement en simulation). Le tri par p-valeur met en tête les gènes les plus significatifs.', 'line_start' => 28, 'line_end' => 32],
                    ['title' => 'Compter les fausses découvertes', 'explanation' => 'Parmi les gènes au FDR inférieur à 5 %, on compte ceux qui ne faisaient pas partie des vrais effets. Leur part doit rester faible.', 'line_start' => 34, 'line_end' => 36],
                    ['title' => 'Dessiner le volcano plot', 'explanation' => 'Chaque point est un gène : l’abscisse donne l’ampleur de l’effet, l’ordonnée -log10(p) sa significativité. Les gènes retenus sont colorés en orange.', 'line_start' => 38, 'line_end' => 44],
                ],
                'parameters' => [
                    ['name' => 'method (multipletests)', 'role' => 'Procédure de correction.', 'effect_if_increased' => '"bonferroni" est plus sévère que "fdr_bh" ; "fdr_by" reste valable sous dépendance quelconque mais est plus conservatrice.', 'starting_value' => '"fdr_bh"'],
                    ['name' => 'alpha', 'role' => 'Niveau de FDR ou de risque global visé.', 'effect_if_increased' => 'Un seuil plus élevé (10 %) retient plus de gènes et plus de faux positifs.', 'starting_value' => '0.05'],
                    ['name' => 'Nombre d’échantillons par groupe', 'role' => 'Taille de chaque groupe comparé.', 'effect_if_increased' => 'Plus d’échantillons augmente la puissance pour chaque gène.', 'starting_value' => 'Au moins 3, idéalement 6 ou plus'],
                ],
            ],
            [
                'slug' => 'r-limma',
                'language' => 'r',
                'libraries' => ['limma'],
                'target_versions' => ['R 4.4', 'limma 3.62 (Bioconductor 3.20)'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(limma))
set.seed(42)

# Expressions simulées (log2) : 5000 gènes, 6 témoins et 6 traités, 200 gènes différents.
n_genes <- 5000
expr <- matrix(rnorm(n_genes * 12, mean = 8, sd = 1), nrow = n_genes,
               dimnames = list(sprintf("G%04d", 1:n_genes), paste0("ech", 1:12)))
vrais <- sample(n_genes, 200)
expr[vrais, 7:12] <- expr[vrais, 7:12] + sample(c(-1.5, 1.5), 200, replace = TRUE)
groupe <- factor(rep(c("temoin", "traite"), each = 6))

# 1. Modèle linéaire par gène, puis variances modérées (bayésien empirique).
plan <- model.matrix(~ groupe)
ajustement <- eBayes(lmFit(expr, plan))

# 2. Tableau des gènes, p-valeurs ajustées par Benjamini-Hochberg.
table_res <- topTable(ajustement, coef = "groupetraite", number = Inf, adjust.method = "BH")
print(head(table_res, 10), digits = 3)
print(summary(decideTests(ajustement, adjust.method = "BH", p.value = 0.05))[, "groupetraite"])

# 3. Fausses découvertes réellement présentes parmi les gènes retenus.
retenus <- rownames(table_res)[table_res$adj.P.Val < 0.05]
cat("Fausses découvertes :", sum(!retenus %in% rownames(expr)[vrais]), "sur", length(retenus), "\n")

# 4. Volcano plot : effet (logFC) contre significativité.
png("analyse-differentielle-omique-r.png", width = 770, height = 495, res = 110)
volcanoplot(ajustement, coef = 2, highlight = 10, names = rownames(expr),
            main = "Gènes différentiellement exprimés")
invisible(dev.off())
RCODE,
                'explanations' => [
                    ['title' => 'Charger limma', 'explanation' => 'limma est distribué par Bioconductor (installation avec BiocManager::install("limma")). Il a été conçu pour les puces à ADN et s’applique au RNA-seq après transformation voom.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Simuler la matrice d’expression', 'explanation' => 'Une ligne par gène, une colonne par échantillon, avec des noms de lignes et de colonnes. Les 200 vrais gènes reçoivent un décalage de plus ou moins 1,5 dans les colonnes des traités ; sample tire un signe par gène, recyclé sur les six colonnes.', 'line_start' => 4, 'line_end' => 10],
                    ['title' => 'Ajuster les modèles', 'explanation' => 'model.matrix crée la matrice de plan : une colonne d’intercept et une colonne groupetraite, dont le coefficient est la différence traité moins témoin. lmFit ajuste un modèle linéaire par gène ; eBayes rétrécit chaque variance vers une valeur commune estimée sur tous les gènes, ce qui donne des t modérés.', 'line_start' => 12, 'line_end' => 14],
                    ['title' => 'Lister les gènes significatifs', 'explanation' => 'topTable trie les gènes par significativité pour le coefficient demandé ; number = Inf les garde tous. decideTests classe chaque gène en Down, NotSig ou Up au seuil de FDR choisi ; on ne garde que la colonne du traitement.', 'line_start' => 16, 'line_end' => 19],
                    ['title' => 'Vérifier les fausses découvertes', 'explanation' => 'On compare les gènes retenus à la liste des vrais effets simulés : ce contrôle n’est possible qu’en simulation, mais il montre ce que garantit le FDR.', 'line_start' => 21, 'line_end' => 23],
                    ['title' => 'Volcano plot', 'explanation' => 'volcanoplot place le logFC en abscisse et le log-odds B (ou -log10 p) en ordonnée ; highlight = 10 affiche le nom des 10 gènes les plus significatifs.', 'line_start' => 25, 'line_end' => 29],
                ],
                'parameters' => [
                    ['name' => 'adjust.method', 'role' => 'Méthode de correction des p-valeurs.', 'effect_if_increased' => '"bonferroni" retient beaucoup moins de gènes que "BH".', 'starting_value' => '"BH"'],
                    ['name' => 'p.value (decideTests)', 'role' => 'Seuil de p-valeur ajustée pour déclarer un gène significatif.', 'effect_if_increased' => 'Un seuil plus élevé retient plus de gènes, avec plus de faux positifs.', 'starting_value' => '0.05'],
                    ['name' => 'lfc', 'role' => 'Seuil minimal de log fold change (argument de topTable et decideTests, non utilisé ici).', 'effect_if_increased' => 'Un seuil plus élevé ne garde que les effets importants.', 'starting_value' => '0, ou 1 pour exiger un facteur 2'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'valeurs-extremes',
        'title' => 'Théorie des valeurs extrêmes : GEV, dépassements de seuil et niveaux de retour',
        'level' => 'avance',
        'summary' => 'Modéliser les événements rares (pluies, crues, pertes) avec la loi GEV sur les maxima annuels ou la loi de Pareto généralisée au-delà d’un seuil, puis estimer des niveaux de retour.',
        'principle' => 'Les lois usuelles décrivent bien le centre d’une distribution mais mal ses queues, alors que les risques se jouent dans les valeurs extrêmes : la crue centennale, la perte financière exceptionnelle. La théorie des valeurs extrêmes fournit deux approches. La méthode des maxima par blocs garde le maximum de chaque année ; quand la taille des blocs est grande, ces maxima suivent approximativement une loi GEV (generalized extreme value, valeurs extrêmes généralisée), à trois paramètres : position, échelle et forme. Le paramètre de forme décide de l’épaisseur de la queue : nul (Gumbel), positif (queue lourde, Fréchet) ou négatif (queue bornée, Weibull). La méthode des dépassements de seuil (POT, peaks over threshold) garde toutes les valeurs au-delà d’un seuil élevé, ce qui utilise plus de données ; les excès suivent une loi de Pareto généralisée (GPD). On en déduit le niveau de retour à T ans : la valeur dépassée en moyenne une fois tous les T ans. L’incertitude est grande, car on extrapole au-delà des observations : un intervalle de confiance accompagne toujours ces estimations.',
        'when_to_use' => [
            'Vous devez dimensionner un ouvrage ou une réserve face à un événement rare (digue, réseau d’assainissement, provision d’assurance).',
            'Vous voulez estimer la probabilité d’une valeur jamais ou rarement observée dans l’historique.',
            'Vous disposez d’une longue série (idéalement plusieurs dizaines d’années) mesurée de façon homogène.',
        ],
        'when_to_avoid' => [
            'La série présente une tendance ou une rupture (changement climatique, changement d’instrument) : il faut un modèle non stationnaire, avec des paramètres qui dépendent du temps.',
            'Les observations au-delà du seuil sont fortement dépendantes (plusieurs jours d’un même épisode) et non déclusterisées.',
            'La série est trop courte : avec 10 maxima annuels, un niveau de retour à 100 ans n’a presque pas de sens.',
        ],
        'result_reading' => 'L’affichage du modèle GEV donne les trois paramètres estimés par maximum de vraisemblance. Le paramètre de forme (c en Python, shape en R ; attention, SciPy utilise la convention de signe opposée à celle des hydrologues) doit être proche de 0 pour ces pluies simulées selon une loi gamma, dont la queue est de type Gumbel. Le tableau des niveaux de retour donne, pour 10, 50 et 100 ans, la valeur estimée et son intervalle de confiance : les intervalles s’élargissent fortement avec la période, c’est normal. Avec 30 maxima seulement, une borne supérieure à 100 ans très éloignée de l’estimation est fréquente. L’approche POT doit donner des niveaux de retour du même ordre de grandeur, souvent avec des intervalles plus étroits car elle utilise plus de valeurs. Le graphique de diagnostic compare les quantiles du modèle et des données (QQ-plot) : les points doivent suivre la diagonale. Le graphique de vie résiduelle moyenne aide à choisir le seuil : au-delà d’un bon seuil, la courbe devient à peu près linéaire. Si les deux approches divergent beaucoup, revoyez le seuil et la taille des blocs.',
        'report_sentence' => 'Une loi GEV ajustée aux [30] maxima annuels de pluie journalière (forme = [0,05], IC à 95 % [a ; b]) donne un niveau de retour centennal de [45] mm (IC à 95 % [c ; d]) ; l’approche par dépassement du quantile à 99 % conduit à une estimation cohérente de [44] mm.',
        'common_errors' => [
            'Ajuster une loi normale aux extrêmes : elle sous-estime gravement la probabilité des valeurs rares.',
            'Choisir un seuil POT trop bas (le modèle GPD ne s’applique pas) ou trop haut (trop peu de dépassements, variance énorme).',
            'Garder des dépassements consécutifs d’un même épisode : ils ne sont pas indépendants ; regroupez-les (declustering).',
            'Donner un niveau de retour sans intervalle de confiance, ou extrapoler bien au-delà de la longueur de la série.',
            'Interpréter « crue centennale » comme « une crue tous les cent ans exactement » : c’est une probabilité annuelle de 1 %.',
        ],
        'program_part' => $partie,
        'visualization' => 'distribution',
        'taxonomies' => ['domaine-methodes-avancees', 'domaine-statistique', 'objectif-detecter-anomalies', 'objectif-prevoir', 'etape-entrainer', 'outil-pyextremes', 'outil-pandas', 'outil-extremes'],
        'variants' => [
            [
                'slug' => 'python-pyextremes',
                'language' => 'python',
                'libraries' => ['pyextremes', 'pandas', 'numpy', 'matplotlib'],
                'target_versions' => ['Python 3.12', 'pyextremes 2.3', 'pandas 2.2', 'matplotlib 3.9'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np
import pandas as pd
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
from pyextremes import EVA

# Pluie journalière simulée sur 30 ans (mm), loi gamma asymétrique.
rng = np.random.default_rng(42)
np.random.seed(42)   # générateur global, utilisé par le bootstrap de pyextremes
dates = pd.date_range("1990-01-01", periods=30 * 365, freq="D")
pluie = pd.Series(rng.gamma(shape=0.6, scale=6, size=dates.size), index=dates, name="pluie")

# 1. Maxima annuels (block maxima) et loi des valeurs extrêmes généralisée (GEV).
modele = EVA(pluie)
modele.get_extremes(method="BM", block_size="365.2425D")
modele.fit_model(model="MLE", distribution="genextreme")
print(modele)
resume = modele.get_summary(return_period=[10, 50, 100], alpha=0.95, n_samples=500)
print(resume.round(2))
modele.plot_diagnostic(alpha=0.95)
plt.savefig("valeurs-extremes-py.png", dpi=110, bbox_inches="tight")

# 2. Dépassements de seuil (POT) et loi de Pareto généralisée (GPD).
seuil = pluie.quantile(0.99)
pot = EVA(pluie)
pot.get_extremes(method="POT", threshold=seuil, r="24h")
print("Seuil :", round(seuil, 2), "mm ; dépassements :", len(pot.extremes))
pot.fit_model(model="MLE", distribution="genpareto")
print(pot.get_summary(return_period=[10, 50, 100], alpha=0.95, n_samples=500).round(2))
PY,
                'explanations' => [
                    ['title' => 'Importer', 'explanation' => 'pyextremes enveloppe tout le flux d’analyse dans la classe EVA : extraction des extrêmes, ajustement, niveaux de retour et graphiques de diagnostic. Elle s’appuie sur les lois de SciPy.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Simuler la série', 'explanation' => 'pyextremes attend une série pandas indexée par des dates. Une loi gamma de forme 0,6 imite des pluies journalières : beaucoup de petites valeurs, quelques fortes. Les intervalles de confiance sont obtenus par bootstrap avec le générateur global de NumPy, d’où np.random.seed.', 'line_start' => 8, 'line_end' => 12],
                    ['title' => 'Ajuster une GEV aux maxima annuels', 'explanation' => 'get_extremes avec method="BM" garde le maximum de chaque bloc d’une année moyenne. fit_model ajuste la loi genextreme par maximum de vraisemblance. get_summary calcule les niveaux de retour et leurs intervalles à 95 % à partir de 500 rééchantillonnages. plot_diagnostic trace niveaux de retour, densité, QQ-plot et PP-plot.', 'line_start' => 14, 'line_end' => 22],
                    ['title' => 'Ajuster une GPD aux dépassements', 'explanation' => 'Le seuil est fixé au quantile à 99 % des pluies journalières. r="24h" impose 24 heures entre deux pics retenus, pour ne garder qu’un dépassement par épisode (declustering). La loi genpareto est ajustée aux excès au-delà du seuil, puis les niveaux de retour sont recalculés.', 'line_start' => 24, 'line_end' => 30],
                ],
                'parameters' => [
                    ['name' => 'block_size', 'role' => 'Durée de chaque bloc pour les maxima.', 'effect_if_increased' => 'Des blocs plus longs donnent des maxima mieux décrits par la GEV, mais moins nombreux.', 'starting_value' => '"365.2425D" (une année)'],
                    ['name' => 'threshold', 'role' => 'Seuil au-delà duquel les valeurs sont gardées (POT).', 'effect_if_increased' => 'Un seuil plus haut réduit le biais mais aussi le nombre de dépassements.', 'starting_value' => 'Quantile 0.95 à 0.99, à valider sur le graphique de vie résiduelle moyenne'],
                    ['name' => 'r', 'role' => 'Durée minimale entre deux dépassements retenus.', 'effect_if_increased' => 'Une durée plus longue regroupe davantage les épisodes.', 'starting_value' => '"24h" pour des pluies, plusieurs jours pour des crues'],
                    ['name' => 'n_samples', 'role' => 'Nombre de rééchantillonnages bootstrap pour les intervalles.', 'effect_if_increased' => 'Plus d’échantillons stabilise les bornes, au prix du temps de calcul.', 'starting_value' => '500 à 1000'],
                ],
            ],
            [
                'slug' => 'r-extremes',
                'language' => 'r',
                'libraries' => ['extRemes'],
                'target_versions' => ['R 4.4', 'extRemes 2.1'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(extRemes))
set.seed(42)

# Pluie journalière simulée sur 30 ans (mm).
dates <- seq(as.Date("1990-01-01"), by = "day", length.out = 30 * 365)
pluie <- rgamma(length(dates), shape = 0.6, scale = 6)

# 1. Maxima annuels et loi GEV.
maxima <- as.numeric(tapply(pluie, format(dates, "%Y"), max))
gev <- fevd(maxima, type = "GEV", method = "MLE")
summary(gev)
print(return.level(gev, return.period = c(10, 50, 100), do.ci = TRUE))

# 2. Dépassements du quantile à 99 % et loi de Pareto généralisée.
seuil <- quantile(pluie, 0.99)
gpd <- fevd(pluie, threshold = seuil, type = "GP", time.units = "365/year")
print(round(gpd$results$par, 3))
print(return.level(gpd, return.period = c(10, 50, 100), do.ci = TRUE))

# 3. Graphiques de diagnostic et aide au choix du seuil.
png("valeurs-extremes-r.png", width = 770, height = 640, res = 110)
plot(gev)
invisible(dev.off())
png("valeurs-extremes-seuil-r.png", width = 770, height = 495, res = 110)
mrlplot(pluie)
invisible(dev.off())
RCODE,
                'explanations' => [
                    ['title' => 'Charger extRemes', 'explanation' => 'extRemes ajuste les lois GEV, GP et leurs variantes non stationnaires avec la fonction unique fevd. Le package evd offre des fonctions proches (fgev, fpot).', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Simuler la série', 'explanation' => 'Une date par jour sur 30 ans et une pluie tirée dans une loi gamma, comme en Python (tirages différents).', 'line_start' => 4, 'line_end' => 6],
                    ['title' => 'Ajuster la GEV', 'explanation' => 'tapply calcule le maximum par année. fevd ajuste la loi GEV ; summary affiche les paramètres (location, scale, shape), leurs erreurs-types, la log-vraisemblance et l’AIC. return.level avec do.ci = TRUE donne les niveaux de retour et leurs intervalles à 95 %.', 'line_start' => 8, 'line_end' => 12],
                    ['title' => 'Ajuster la GPD', 'explanation' => 'Avec type = "GP" et un seuil, fevd ne garde que les excès. time.units = "365/year" indique qu’il y a 365 observations par an, indispensable pour convertir en niveaux de retour annuels. results$par contient l’échelle et la forme estimées.', 'line_start' => 14, 'line_end' => 18],
                    ['title' => 'Contrôler les ajustements', 'explanation' => 'plot appliqué au modèle trace QQ-plot, densité et courbe des niveaux de retour. mrlplot trace la vie résiduelle moyenne en fonction du seuil : choisissez un seuil à partir duquel la courbe est à peu près linéaire.', 'line_start' => 20, 'line_end' => 26],
                ],
                'parameters' => [
                    ['name' => 'type', 'role' => 'Loi ajustée : "GEV", "Gumbel", "GP" ou "Exponential".', 'effect_if_increased' => '"Gumbel" fixe la forme à 0 : modèle plus simple, à comparer à la GEV par un test de rapport de vraisemblance.', 'starting_value' => '"GEV" pour des maxima'],
                    ['name' => 'threshold', 'role' => 'Seuil pour la loi GP.', 'effect_if_increased' => 'Un seuil plus haut garde moins de dépassements et augmente la variance.', 'starting_value' => 'Quantile 0.99, vérifié avec mrlplot'],
                    ['name' => 'return.period', 'role' => 'Périodes de retour demandées, en années.', 'effect_if_increased' => 'Une période plus longue extrapole davantage et élargit l’intervalle.', 'starting_value' => 'c(10, 50, 100)'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'donnees-fonctionnelles',
        'title' => 'Analyse de données fonctionnelles : lissage, ACP fonctionnelle et classification',
        'level' => 'avance',
        'summary' => 'Traiter chaque courbe (température annuelle, spectre, signal) comme une seule observation : la lisser sur une base de B-splines, en extraire les modes de variation et la classer.',
        'principle' => 'Dans l’analyse de données fonctionnelles, l’observation n’est pas un nombre ni un vecteur, mais une courbe entière : la température d’une ville au fil de l’année, la croissance d’un enfant, un spectre infrarouge. Chaque courbe est mesurée en de nombreux points, avec du bruit. On commence par la lisser en l’écrivant comme une combinaison de fonctions de base, souvent des B-splines, éventuellement avec une pénalité qui limite sa rugosité ; on obtient une fonction que l’on peut évaluer partout et dériver (vitesse, accélération). On peut alors calculer une courbe moyenne, et réaliser une ACP fonctionnelle : ses composantes sont des fonctions propres qui décrivent les principaux modes de variation autour de la moyenne (courbe plus haute partout, amplitude plus forte, décalage dans le temps), et chaque courbe reçoit des scores sur ces composantes. Ces scores, ou les courbes elles-mêmes, servent ensuite à classer, à regrouper ou à prédire. Les données sont simulées : 60 courbes de température annuelle, pour deux types de climat qui diffèrent par l’amplitude saisonnière.',
        'when_to_use' => [
            'Chaque individu est décrit par une courbe mesurée sur une grille fine (temps, longueur d’onde, âge).',
            'Vous voulez exploiter la forme des courbes (amplitude, pente, position des pics) plutôt que des points isolés.',
            'Les mesures sont nombreuses et très corrélées entre points voisins, ce qui rend les méthodes multivariées classiques instables.',
        ],
        'when_to_avoid' => [
            'Chaque individu n’a que quelques mesures irrégulières : le lissage individuel est peu fiable, préférez des modèles mixtes ou une ACP fonctionnelle pour données éparses.',
            'Les courbes sont fortement décalées dans le temps les unes par rapport aux autres : alignez-les d’abord (recalage, registration), sinon la moyenne écrase les pics.',
            'Une ou deux caractéristiques simples (maximum, aire) répondent déjà à la question.',
        ],
        'result_reading' => 'La moyenne à mi-année donne la température de la courbe moyenne au point 0,5, proche du sommet de la saison chaude dans cette simulation ; la vitesse maximale est la plus forte pente de réchauffement, en degrés par unité de temps (l’année entière vaut 1). La part de variance expliquée de l’ACP fonctionnelle doit être dominée par la première composante, qui correspond ici à l’amplitude saisonnière : sa fonction propre a la forme d’une sinusoïde. Les scores moyens de cette composante doivent être de signes opposés pour les deux climats (le signe d’une fonction propre est arbitraire, seul l’écart compte). En Python, l’exactitude des k plus proches voisins fonctionnels sur le jeu de test doit être élevée, puisque les deux climats sont bien séparés ; en R, la table croise classes prévues et observées sur les données d’apprentissage elles-mêmes, ce qui surestime la performance. Un avertissement de glm sur des probabilités égales à 0 ou 1 signifie que les groupes sont parfaitement séparés. Sur le graphique, les courbes lissées des deux climats doivent se distinguer par leur amplitude, et la première fonction propre doit être une onde annuelle.',
        'report_sentence' => 'Après lissage de chaque courbe sur 15 B-splines, la première composante de l’ACP fonctionnelle explique [85] % de la variabilité et correspond à l’amplitude saisonnière ; un classifieur des k plus proches voisins appliqué aux courbes atteint une exactitude de [0,95] sur l’échantillon de test.',
        'common_errors' => [
            'Choisir trop de fonctions de base sans pénalité : la courbe lissée reproduit le bruit.',
            'Traiter les points de mesure comme des variables indépendantes dans une ACP classique, sans tenir compte de leur ordre ni de leur continuité.',
            'Oublier d’aligner les courbes décalées dans le temps avant de calculer moyenne et composantes.',
            'Interpréter le signe d’une fonction propre : il est arbitraire, seule la forme compte.',
            'Évaluer un classifieur de courbes sur les données d’apprentissage.',
        ],
        'program_part' => $partie,
        'visualization' => 'pca',
        'taxonomies' => ['domaine-methodes-avancees', 'domaine-analyse-multivariee', 'objectif-reduction-dimension', 'objectif-classification', 'etape-preparer', 'etape-entrainer', 'outil-scikit-fda', 'outil-scikit-learn', 'outil-fda'],
        'variants' => [
            [
                'slug' => 'python-scikit-fda',
                'language' => 'python',
                'libraries' => ['scikit-fda', 'scikit-learn', 'numpy', 'matplotlib'],
                'target_versions' => ['Python 3.12', 'scikit-fda 0.9', 'scikit-learn 1.5', 'matplotlib 3.9'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
from skfda import FDataGrid
from skfda.representation.basis import BSplineBasis
from skfda.preprocessing.dim_reduction import FPCA
from skfda.ml.classification import KNeighborsClassifier
from sklearn.model_selection import train_test_split

# 60 courbes de température sur une année (101 instants), deux types de climat.
rng = np.random.default_rng(42)
t = np.linspace(0, 1, 101)
groupe = np.repeat([0, 1], 30)               # 0 : océanique, 1 : continental
amplitude = np.where(groupe == 0, 6, 10) + rng.normal(0, 1, 60)
decalage = rng.normal(0, 0.03, 60)
courbes = (12 + amplitude[:, None] * np.sin(2 * np.pi * (t - 0.3 - decalage[:, None]))
           + rng.normal(0, 1, (60, t.size)))
fd = FDataGrid(data_matrix=courbes, grid_points=t)

# 1. Lissage sur une base de 15 B-splines, courbe moyenne et dérivée.
fd_lisse = fd.to_basis(BSplineBasis(n_basis=15))
moyenne = fd_lisse.mean()
vitesse = fd_lisse.derivative()   # vitesse de variation de la température
print("Moyenne à mi-année :", np.round(moyenne([0.5]).ravel(), 2), "; vitesse max :", np.round(vitesse(t).max(), 1))

# 2. ACP fonctionnelle : principaux modes de variation des courbes.
fpca = FPCA(n_components=3)
scores = fpca.fit_transform(fd_lisse)
print("Part de variance expliquée :", np.round(fpca.explained_variance_ratio_, 3))
print("Score moyen sur la 1re composante, par groupe :",
      np.round([scores[groupe == g, 0].mean() for g in (0, 1)], 2))

# 3. Classification de courbes entières (k plus proches voisins fonctionnels).
X_train, X_test, y_train, y_test = train_test_split(
    fd, groupe, test_size=0.3, random_state=42, stratify=groupe)
knn = KNeighborsClassifier(n_neighbors=5).fit(X_train, y_train)
print("Exactitude sur le test :", round(knn.score(X_test, y_test), 3))

# 4. Graphique : courbes lissées par groupe et première fonction propre.
fig, axes = plt.subplots(1, 2, figsize=(11, 4))
fd_lisse.plot(axes=axes[0], group=groupe, group_colors=["#0891b2", "#c2410c"])
fpca.components_[0].plot(axes=axes[1])
axes[0].set_title("Courbes lissées par climat")
plt.savefig("donnees-fonctionnelles-py.png", dpi=110, bbox_inches="tight")
PY,
                'explanations' => [
                    ['title' => 'Importer scikit-fda', 'explanation' => 'scikit-fda (module skfda) suit l’interface de scikit-learn : FDataGrid stocke des courbes mesurées sur une grille, BSplineBasis définit la base de lissage, FPCA et KNeighborsClassifier s’utilisent avec fit et transform ou predict.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Simuler les courbes', 'explanation' => 'Chaque courbe est une onde annuelle autour de 12 degrés, d’amplitude plus forte pour le climat continental, légèrement décalée dans le temps, plus un bruit de mesure. FDataGrid reçoit une matrice d’une ligne par courbe et la grille des instants.', 'line_start' => 11, 'line_end' => 19],
                    ['title' => 'Lisser, moyenner, dériver', 'explanation' => 'to_basis projette chaque courbe sur 15 B-splines : on obtient des fonctions lisses (FDataBasis). mean donne la courbe moyenne, derivative la dérivée de chaque courbe. Une fonction s’évalue en l’appelant avec des instants, ce qui renvoie un tableau à trois dimensions (courbes, instants, valeurs).', 'line_start' => 21, 'line_end' => 25],
                    ['title' => 'ACP fonctionnelle', 'explanation' => 'FPCA calcule 3 fonctions propres et les scores de chaque courbe. explained_variance_ratio_ donne la part de variabilité de chaque composante. On compare ensuite le score moyen des deux climats sur la première.', 'line_start' => 27, 'line_end' => 32],
                    ['title' => 'Classer les courbes', 'explanation' => 'train_test_split accepte directement un objet FDataGrid. Le classifieur des 5 plus proches voisins mesure la distance entre courbes entières (norme L2) ; score renvoie l’exactitude sur les 30 % de courbes mises de côté.', 'line_start' => 34, 'line_end' => 38],
                    ['title' => 'Représenter', 'explanation' => 'plot d’un objet fonctionnel trace toutes ses courbes ; group et group_colors colorent selon le climat. components_ contient les fonctions propres, dont on trace la première.', 'line_start' => 40, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'n_basis', 'role' => 'Nombre de B-splines de la base de lissage.', 'effect_if_increased' => 'Plus de fonctions suivent mieux les détails mais aussi le bruit.', 'starting_value' => '10 à 20 pour une courbe annuelle'],
                    ['name' => 'n_components', 'role' => 'Nombre de fonctions propres de l’ACP fonctionnelle.', 'effect_if_increased' => 'Plus de composantes décrivent des variations plus fines et moins interprétables.', 'starting_value' => '3, puis selon la variance cumulée'],
                    ['name' => 'n_neighbors', 'role' => 'Nombre de courbes voisines qui votent pour la classe.', 'effect_if_increased' => 'Plus de voisins lisse la décision et réduit la sensibilité aux courbes atypiques.', 'starting_value' => '5'],
                ],
            ],
            [
                'slug' => 'r-fda',
                'language' => 'r',
                'libraries' => ['fda'],
                'target_versions' => ['R 4.4', 'fda 6.2'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(fda))
set.seed(42)

# 60 courbes de température sur une année (101 instants), deux types de climat.
t <- seq(0, 1, length.out = 101)
groupe <- rep(c("oceanique", "continental"), each = 30)
amplitude <- ifelse(groupe == "oceanique", 6, 10) + rnorm(60, 0, 1)
decalage <- rnorm(60, 0, 0.03)
courbes <- sapply(1:60, function(i) 12 + amplitude[i] * sin(2 * pi * (t - 0.3 - decalage[i])) +
  rnorm(length(t), 0, 1))           # matrice de 101 instants x 60 courbes

# 1. Lissage sur 15 B-splines avec pénalité de rugosité, moyenne et dérivée.
base <- create.bspline.basis(rangeval = c(0, 1), nbasis = 15)
param <- fdPar(base, Lfdobj = 2, lambda = 1e-5)
fd_lisse <- smooth.basis(t, courbes, param)$fd
moyenne <- mean.fd(fd_lisse)
vitesse <- deriv.fd(fd_lisse, 1)
cat("Moyenne à mi-année :", round(eval.fd(0.5, moyenne), 2),
    "; vitesse max :", round(max(eval.fd(t, vitesse)), 1), "\n")

# 2. ACP fonctionnelle.
acpf <- pca.fd(fd_lisse, nharm = 3)
print(round(acpf$varprop, 3))
print(round(tapply(acpf$scores[, 1], groupe, mean), 2))

# 3. Classer les courbes à partir de leurs scores (régression logistique).
donnees <- data.frame(continental = as.integer(groupe == "continental"), acpf$scores)
modele <- glm(continental ~ X1 + X2 + X3, data = donnees, family = binomial)
print(table(prevu = fitted(modele) > 0.5, observe = donnees$continental))

# 4. Graphiques : courbes lissées et fonctions propres.
png("donnees-fonctionnelles-r.png", width = 770, height = 495, res = 110)
par(mfrow = c(1, 2))
invisible(plot(fd_lisse, col = ifelse(groupe == "oceanique", "#0891b2", "#c2410c"), lty = 1))
invisible(plot(acpf$harmonics, main = "Fonctions propres"))
invisible(dev.off())
RCODE,
                'explanations' => [
                    ['title' => 'Charger fda', 'explanation' => 'fda est le package de référence de Ramsay et Silverman, auteurs du domaine. Il représente les courbes par des objets fd (coefficients sur une base).', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Simuler les courbes', 'explanation' => 'sapply renvoie une colonne par courbe : fda attend les instants en lignes et les courbes en colonnes, à l’inverse de scikit-fda.', 'line_start' => 4, 'line_end' => 10],
                    ['title' => 'Lisser avec pénalité', 'explanation' => 'create.bspline.basis crée 15 B-splines sur l’intervalle [0, 1]. fdPar ajoute une pénalité sur la dérivée seconde (Lfdobj = 2), de poids lambda : plus lambda est grand, plus la courbe est lisse. smooth.basis ajuste chaque courbe. mean.fd et deriv.fd donnent la moyenne et les dérivées, eval.fd évalue une fonction en des instants.', 'line_start' => 12, 'line_end' => 19],
                    ['title' => 'ACP fonctionnelle', 'explanation' => 'pca.fd calcule 3 fonctions propres (harmonics), leur part de variance (varprop) et les scores de chaque courbe. tapply compare le score moyen des deux climats sur la première composante.', 'line_start' => 21, 'line_end' => 24],
                    ['title' => 'Classer à partir des scores', 'explanation' => 'Les scores deviennent des variables ordinaires X1 à X3 dans une régression logistique. La table croise classes prévues (probabilité supérieure à 0,5) et observées, ici sur les données d’apprentissage : pour une vraie évaluation, utilisez une validation croisée.', 'line_start' => 26, 'line_end' => 29],
                    ['title' => 'Tracer', 'explanation' => 'plot appliqué à un objet fd trace toutes les courbes ; invisible masque le texte « done » qu’il renvoie. Le second panneau trace les trois fonctions propres.', 'line_start' => 31, 'line_end' => 36],
                ],
                'parameters' => [
                    ['name' => 'nbasis', 'role' => 'Nombre de B-splines.', 'effect_if_increased' => 'Plus de fonctions donnent plus de souplesse ; la pénalité lambda évite alors de suivre le bruit.', 'starting_value' => '15'],
                    ['name' => 'lambda', 'role' => 'Poids de la pénalité de rugosité.', 'effect_if_increased' => 'Une valeur plus grande donne des courbes plus lisses, jusqu’à des droites.', 'starting_value' => '1e-6 à 1e-2, choisi par validation croisée généralisée (gcv)'],
                    ['name' => 'nharm', 'role' => 'Nombre de fonctions propres calculées.', 'effect_if_increased' => 'Plus de fonctions décrivent des variations plus fines.', 'starting_value' => '3'],
                ],
            ],
        ],
    ],
];

$liens = [
    ['statistique-bayesienne', 'lois-probabilite', 'precedente'],
    ['statistique-bayesienne', 'ab-testing', 'suivante'],
    ['statistique-bayesienne', 'intervalles-confiance-bootstrap', 'alternative'],
    ['inference-causale', 'regression-logistique', 'precedente'],
    ['inference-causale', 'ab-testing', 'suivante'],
    ['inference-causale', 'variables-instrumentales', 'alternative'],
    ['ab-testing', 'logique-test-statistique', 'precedente'],
    ['ab-testing', 'tests-multiples', 'suivante'],
    ['ab-testing', 'taille-effet', 'alternative'],
    ['ab-testing', 'statistique-bayesienne', 'alternative'],
    ['analyse-survie', 'comparer-deux-moyennes', 'precedente'],
    ['analyse-survie', 'regression-logistique', 'alternative'],
    ['analyse-survie', 'inference-causale', 'suivante'],
    ['donnees-spatiales', 'cartes-geographiques', 'precedente'],
    ['donnees-spatiales', 'autocorrelation-acf-pacf', 'alternative'],
    ['donnees-spatiales', 'processus-gaussiens', 'suivante'],
    ['graphes-reseaux', 'distances-similarites', 'precedente'],
    ['graphes-reseaux', 'cah', 'alternative'],
    ['graphes-reseaux', 'systemes-recommandation', 'suivante'],
    ['systemes-recommandation', 'svd-decomposition', 'precedente'],
    ['systemes-recommandation', 'knn', 'alternative'],
    ['systemes-recommandation', 'graphes-reseaux', 'alternative'],
    ['systemes-recommandation', 'descente-gradient', 'precedente'],
    ['apprentissage-renforcement', 'descente-gradient', 'precedente'],
    ['apprentissage-renforcement', 'ab-testing', 'alternative'],
    ['statistique-enquete', 'indicateurs-position-dispersion', 'precedente'],
    ['statistique-enquete', 'intervalles-confiance-bootstrap', 'alternative'],
    ['statistique-enquete', 'inference-causale', 'suivante'],
    ['analyse-differentielle-omique', 'tests-multiples', 'precedente'],
    ['analyse-differentielle-omique', 'comparer-deux-moyennes', 'precedente'],
    ['analyse-differentielle-omique', 'regression-regularisee', 'alternative'],
    ['valeurs-extremes', 'lois-probabilite', 'precedente'],
    ['valeurs-extremes', 'detection-anomalies', 'alternative'],
    ['valeurs-extremes', 'optimisation-maximum-vraisemblance', 'precedente'],
    ['donnees-fonctionnelles', 'acp', 'precedente'],
    ['donnees-fonctionnelles', 'regression-polynomiale-splines-gam', 'alternative'],
    ['donnees-fonctionnelles', 'knn', 'suivante'],
];

// Outils nouveaux des lots 86 et 87.
$outils = [
    'outil-pymc' => 'PyMC',
    'outil-arviz' => 'ArviZ',
    'outil-rstanarm' => 'rstanarm (R)',
    'outil-matchit' => 'MatchIt (R)',
    'outil-pwr' => 'pwr (R)',
    'outil-lifelines' => 'lifelines',
    'outil-survival' => 'survival (R)',
    'outil-survminer' => 'survminer (R)',
    'outil-pysal' => 'PySAL (libpysal, esda)',
    'outil-pykrige' => 'PyKrige',
    'outil-spdep' => 'spdep (R)',
    'outil-gstat' => 'gstat (R)',
    'outil-igraph' => 'igraph',
    'outil-recommenderlab' => 'recommenderlab (R)',
    'outil-gymnasium' => 'Gymnasium',
    'outil-samplics' => 'samplics',
    'outil-survey' => 'survey (R)',
    'outil-limma' => 'limma (R)',
    'outil-pyextremes' => 'pyextremes',
    'outil-extremes' => 'extRemes (R)',
    'outil-scikit-fda' => 'scikit-fda',
    'outil-fda' => 'fda (R)',
    'outil-fairlearn' => 'Fairlearn',
    'outil-validate' => 'validate (R)',
    'outil-renv' => 'renv (R)',
    'outil-digest' => 'digest (R)',
];

return [
    'taxonomies' => array_map(
        fn (string $slug, string $nom) => ['type' => 'outil', 'name' => $nom, 'slug' => $slug],
        array_keys($outils),
        $outils,
    ),
    'fiches' => $fiches,
    'links' => $liens,
];
