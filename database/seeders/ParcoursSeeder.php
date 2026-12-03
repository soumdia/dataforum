<?php

namespace Database\Seeders;

use App\Models\Fiche;
use App\Models\Parcours;
use Illuminate\Database\Seeder;

/**
 * Parcours méthodologiques. Chacun part du fichier de données brut :
 * on charge le CSV, on l'affiche, on le comprend, puis on suit la démarche propre au problème.
 */
class ParcoursSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->definitions() as $definition) {
            $steps = $definition['steps'];
            unset($definition['steps']);

            $parcours = Parcours::query()->updateOrCreate(
                ['slug' => $definition['slug']],
                $definition,
            );

            foreach ($steps as $position => $step) {
                $ficheId = isset($step['fiche'])
                    ? Fiche::query()->where('slug', $step['fiche'])->value('id')
                    : null;

                $parcours->steps()->updateOrCreate(
                    ['position' => $position + 1],
                    [
                        'fiche_id' => $ficheId,
                        'title' => $step['title'],
                        'description' => $step['description'],
                    ],
                );
            }

            $parcours->steps()->where('position', '>', count($steps))->delete();
        }
    }

    /**
     * Les premières étapes, communes à toute analyse : partir du fichier.
     */
    private function startFromTheFile(string $graphFiche = 'choisir-graphique'): array
    {
        return [
            ['title' => 'Charger le fichier CSV', 'description' => 'Lisez le fichier avec le bon séparateur, la bonne décimale et le bon encodage. Vérifiez tout de suite le nombre de lignes et de colonnes : s’il n’y a qu’une colonne, le séparateur est faux.', 'fiche' => 'charger-csv'],
            ['title' => 'Afficher et décrire le tableau', 'description' => 'Affichez les premières lignes, le type de chaque colonne et un résumé statistique. Repérez les colonnes mal typées, comme un nombre lu comme du texte ou une date restée en chaîne.', 'fiche' => 'premier-contact-dataset'],
            ['title' => 'Identifier le type de chaque variable', 'description' => 'Classez chaque colonne : quantitative continue ou discrète, qualitative nominale ou ordinale. Ce classement décide des graphiques, des tests et des modèles possibles.', 'fiche' => 'typologie-variables'],
            ['title' => 'Contrôler la qualité des données', 'description' => 'Comptez les valeurs manquantes, cherchez les doublons et les valeurs impossibles. Notez chaque problème et la décision prise, avant toute analyse.', 'fiche' => 'valeurs-manquantes-diagnostic'],
            ['title' => 'Regarder les données en graphiques', 'description' => 'Tracez la distribution des variables importantes et leurs relations. Un graphique révèle souvent ce qu’un tableau de chiffres cache : asymétrie, valeurs extrêmes, groupes.', 'fiche' => $graphFiche],
        ];
    }

    private function definitions(): array
    {
        return [
            [
                'slug' => 'classification',
                'problem_type' => 'classification',
                'title' => 'Prédire une catégorie',
                'summary' => 'Attribuer une classe connue à chaque observation, par exemple un diagnostic, un statut ou une espèce.',
                'models' => [
                    ['name' => 'Régression logistique', 'reason' => 'Une référence claire et interprétable pour une classification à classes connues.'],
                    ['name' => 'Forêt aléatoire', 'reason' => 'Une comparaison robuste pour des relations non linéaires sur des données tabulaires.'],
                    ['name' => 'Gradient boosting', 'reason' => 'Souvent le plus performant sur des tableaux, à régler avec une validation croisée.'],
                ],
                'metrics' => [
                    ['key' => 'f1_macro', 'name' => 'F1 macro', 'description' => 'Moyenne le F1 de chaque classe avec le même poids.'],
                    ['key' => 'balanced_accuracy', 'name' => 'Exactitude équilibrée', 'description' => 'Utile lorsque les classes ont des tailles différentes.'],
                    ['key' => 'precision', 'name' => 'Précision', 'description' => 'Parmi les cas signalés, quelle proportion est correcte ?'],
                    ['key' => 'recall', 'name' => 'Rappel', 'description' => 'Parmi les cas positifs réels, quelle proportion est détectée ?'],
                ],
                'steps' => [
                    ...$this->startFromTheFile('diagramme-barres'),
                    ['title' => 'Étudier la cible', 'description' => 'Comptez les observations de chaque classe et demandez-vous quelle erreur coûte le plus cher. Si une classe est rare, l’exactitude seule sera trompeuse.', 'fiche' => 'donnees-desequilibrees'],
                    ['title' => 'Mettre un jeu de test de côté', 'description' => 'Séparez les données avant tout apprentissage, avec un découpage stratifié qui garde la proportion de chaque classe.', 'fiche' => 'separation-entrainement-test'],
                    ['title' => 'Préparer les variables sans fuite', 'description' => 'Encodez les variables qualitatives et mettez à l’échelle dans un pipeline, appris sur l’entraînement seulement.', 'fiche' => 'pipelines-preparation'],
                    ['title' => 'Construire un modèle de référence', 'description' => 'Commencez par une régression logistique : simple, rapide et lisible. Elle fixe le niveau à battre.', 'fiche' => 'regression-logistique'],
                    ['title' => 'Comparer des modèles plus flexibles', 'description' => 'Essayez une forêt aléatoire ou un boosting, avec une validation croisée sur l’entraînement pour comparer à armes égales.', 'fiche' => 'random-forest'],
                    ['title' => 'Évaluer classe par classe', 'description' => 'Lisez la matrice de confusion, la précision et le rappel de chaque classe, pas seulement l’exactitude globale.', 'fiche' => 'matrice-confusion-metriques'],
                    ['title' => 'Choisir le seuil de décision', 'description' => 'Avec la courbe ROC ou précision-rappel, placez le seuil selon le coût des erreurs plutôt que de garder 0,5 par défaut.', 'fiche' => 'courbe-roc-auc'],
                    ['title' => 'Expliquer le modèle et rédiger', 'description' => 'Identifiez les variables qui comptent, décrivez les erreurs restantes et les limites du jeu de test.', 'fiche' => 'importance-variables-permutation'],
                ],
            ],
            [
                'slug' => 'regression',
                'problem_type' => 'regression',
                'title' => 'Prédire une valeur',
                'summary' => 'Estimer une quantité numérique, comme un prix, une durée ou une consommation.',
                'models' => [
                    ['name' => 'Régression linéaire', 'reason' => 'Une référence interprétable pour une relation approximativement linéaire.'],
                    ['name' => 'Forêt aléatoire de régression', 'reason' => 'Une comparaison non linéaire pour des données tabulaires.'],
                    ['name' => 'Gradient boosting', 'reason' => 'Une méthode à comparer lorsque les relations sont complexes.'],
                ],
                'metrics' => [
                    ['key' => 'mae', 'name' => 'MAE', 'description' => 'Erreur absolue moyenne, exprimée dans l’unité de la cible.'],
                    ['key' => 'rmse', 'name' => 'RMSE', 'description' => 'Pénalise davantage les grandes erreurs que la MAE.'],
                    ['key' => 'r2', 'name' => 'R²', 'description' => 'Part de la variance expliquée ; ce n’est pas une erreur dans l’unité métier.'],
                ],
                'steps' => [
                    ...$this->startFromTheFile('histogramme-densite-boxplot'),
                    ['title' => 'Étudier la variable à prédire', 'description' => 'Regardez sa distribution, son unité, ses valeurs plafonnées ou impossibles. Une cible très asymétrique gagne souvent à être transformée.', 'fiche' => 'transformations-variables'],
                    ['title' => 'Repérer les relations utiles', 'description' => 'Tracez la cible contre chaque variable explicative et calculez les corrélations pour savoir par où commencer.', 'fiche' => 'nuage-points-correlation'],
                    ['title' => 'Séparer entraînement et test', 'description' => 'Figez un test représentatif avant d’ajuster quoi que ce soit ; respectez l’ordre du temps si les données sont datées.', 'fiche' => 'separation-entrainement-test'],
                    ['title' => 'Établir une référence', 'description' => 'Comparez d’abord à une prédiction naïve (la moyenne), puis à une régression linéaire dont vous lirez les coefficients.', 'fiche' => 'regression-lineaire-multiple'],
                    ['title' => 'Vérifier les hypothèses', 'description' => 'Examinez les résidus : forme, variance, points influents. Ils indiquent si un modèle plus souple est nécessaire.', 'fiche' => 'diagnostic-regression'],
                    ['title' => 'Essayer un modèle non linéaire', 'description' => 'Une forêt aléatoire ou un boosting capte les effets de seuil et les interactions ; comparez sur le même jeu de test.', 'fiche' => 'gradient-boosting'],
                    ['title' => 'Mesurer l’erreur dans l’unité métier', 'description' => 'Rapportez MAE et RMSE dans l’unité de la cible et cherchez les sous-groupes où le modèle se trompe le plus.', 'fiche' => 'metriques-regression'],
                    ['title' => 'Interpréter et rédiger', 'description' => 'Expliquez quelles variables pèsent, donnez l’erreur typique et ses limites ; ne présentez pas le R² seul.', 'fiche' => 'importance-variables-permutation'],
                ],
            ],
            [
                'slug' => 'clustering',
                'problem_type' => 'clustering',
                'title' => 'Découvrir des groupes',
                'summary' => 'Regrouper des observations semblables sans cible connue, puis décrire et nommer les groupes.',
                'models' => [
                    ['name' => 'K-means', 'reason' => 'Un premier essai pour des groupes compacts et des variables numériques mises à l’échelle.'],
                    ['name' => 'Classification hiérarchique (CAH)', 'reason' => 'Permet de voir les regroupements à plusieurs niveaux et de choisir le nombre de classes.'],
                    ['name' => 'DBSCAN', 'reason' => 'Repère des groupes de formes variées et laisse de côté les observations isolées.'],
                ],
                'metrics' => [
                    ['key' => 'silhouette', 'name' => 'Silhouette', 'description' => 'Évalue cohésion et séparation selon la distance choisie.'],
                    ['key' => 'stability', 'name' => 'Stabilité', 'description' => 'Vérifie si des choix raisonnables de données ou de paramètres conservent les groupes.'],
                    ['key' => 'interpretation', 'name' => 'Interprétabilité', 'description' => 'Vérifie que les profils obtenus sont compréhensibles et utiles au besoin initial.'],
                ],
                'steps' => [
                    ...$this->startFromTheFile('nuage-points-correlation'),
                    ['title' => 'Choisir les variables et les mettre à l’échelle', 'description' => 'Gardez les variables qui ont un sens pour la question posée et mettez-les sur une même échelle, sinon la plus grande écrase les autres.', 'fiche' => 'mise-a-echelle'],
                    ['title' => 'Résumer avec une ACP', 'description' => 'Une analyse en composantes principales montre la structure du tableau et retire le bruit avant le regroupement.', 'fiche' => 'acp'],
                    ['title' => 'Former les groupes', 'description' => 'Testez K-means et une classification hiérarchique ; comparez quelques nombres de groupes.', 'fiche' => 'k-means'],
                    ['title' => 'Choisir le nombre de groupes', 'description' => 'Croisez le dendrogramme, la silhouette et la stabilité ; aucun indicateur ne décide seul.', 'fiche' => 'evaluer-clustering'],
                    ['title' => 'Décrire chaque groupe', 'description' => 'Repérez les variables qui caractérisent chaque classe et donnez-lui un nom compréhensible.', 'fiche' => 'hcpc'],
                    ['title' => 'Traduire en décisions', 'description' => 'Présentez les profils avec leurs effectifs, ce qui les distingue et ce que l’on peut en faire concrètement.', 'fiche' => 'rediger-resultats'],
                ],
            ],
            [
                'slug' => 'detection-anomalies',
                'problem_type' => 'anomaly',
                'title' => 'Repérer des observations atypiques',
                'summary' => 'Faire ressortir les observations rares à examiner, même sans exemples fiables d’anomalies.',
                'models' => [
                    ['name' => 'Isolation Forest', 'reason' => 'Une référence pratique pour classer les observations selon leur degré d’isolement.'],
                    ['name' => 'Local Outlier Factor', 'reason' => 'Compare la densité locale d’une observation à celle de ses voisines.'],
                    ['name' => 'Règles simples (IQR, z-score)', 'reason' => 'Faciles à expliquer, utiles comme première référence sur une ou deux variables.'],
                ],
                'metrics' => [
                    ['key' => 'precision_recall', 'name' => 'Précision et rappel', 'description' => 'À privilégier si des anomalies de référence sont étiquetées.'],
                    ['key' => 'top_k', 'name' => 'Précision dans les K premières alertes', 'description' => 'Évalue la qualité des alertes que l’équipe peut réellement examiner.'],
                    ['key' => 'review_rate', 'name' => 'Taux d’alertes à examiner', 'description' => 'Aide à régler le volume de revue ; ce n’est pas une mesure de justesse.'],
                ],
                'steps' => [
                    ...$this->startFromTheFile('histogramme-densite-boxplot'),
                    ['title' => 'Définir ce qui est atypique', 'description' => 'Précisez les conséquences d’une alerte, la période concernée et le nombre d’alertes que l’équipe peut examiner.'],
                    ['title' => 'Commencer par des règles simples', 'description' => 'Sur chaque variable, repérez les valeurs extrêmes avec l’écart interquartile ; elles servent de référence et d’explication.', 'fiche' => 'valeurs-aberrantes'],
                    ['title' => 'Calculer un score d’anomalie', 'description' => 'Comparez une méthode d’isolement et une méthode locale, après mise à l’échelle des variables.', 'fiche' => 'detection-anomalies'],
                    ['title' => 'Fixer un seuil avec prudence', 'description' => 'Si des étiquettes existent, mesurez précision et rappel ; sinon, contrôlez le volume et faites valider un échantillon.', 'fiche' => 'donnees-desequilibrees'],
                    ['title' => 'Organiser la revue humaine', 'description' => 'Conservez le score, les variables qui l’expliquent et la décision prise, pour améliorer le dispositif au fil du temps.'],
                ],
            ],
            [
                'slug' => 'prevision',
                'problem_type' => 'prevision',
                'title' => 'Prévoir dans le temps',
                'summary' => 'Anticiper les valeurs futures d’une série datée, comme des ventes mensuelles ou une fréquentation.',
                'models' => [
                    ['name' => 'Prévision naïve saisonnière', 'reason' => 'Répète la valeur de la même période l’an passé : la référence minimale à battre.'],
                    ['name' => 'Lissage exponentiel (Holt-Winters)', 'reason' => 'Simple et robuste pour une tendance et une saisonnalité régulières.'],
                    ['name' => 'SARIMA', 'reason' => 'Modélise finement l’autocorrélation ; demande une série rendue stationnaire.'],
                ],
                'metrics' => [
                    ['key' => 'mae', 'name' => 'MAE', 'description' => 'Erreur moyenne dans l’unité de la série, facile à communiquer.'],
                    ['key' => 'rmse', 'name' => 'RMSE', 'description' => 'Pénalise les grosses erreurs, utile si un écart important coûte cher.'],
                    ['key' => 'mape', 'name' => 'MAPE', 'description' => 'Erreur en pourcentage, pratique pour comparer des séries d’échelles différentes.'],
                ],
                'steps' => [
                    ['title' => 'Charger le fichier CSV', 'description' => 'Lisez le fichier et vérifiez le nombre de périodes : une série mensuelle sur 12 ans doit compter 144 lignes.', 'fiche' => 'charger-csv'],
                    ['title' => 'Transformer la colonne de dates', 'description' => 'Convertissez la date en vrai type date, triez, fixez la fréquence et vérifiez qu’aucune période ne manque.', 'fiche' => 'manipuler-dates-series'],
                    ['title' => 'Tracer la série', 'description' => 'La courbe montre la tendance, la saisonnalité et les ruptures avant tout calcul.', 'fiche' => 'graphique-serie-temporelle'],
                    ['title' => 'Décomposer la série', 'description' => 'Séparez tendance, saisonnalité et résidu ; choisissez un modèle additif ou multiplicatif.', 'fiche' => 'decomposition-serie'],
                    ['title' => 'Rendre la série stationnaire', 'description' => 'Testez la stationnarité, puis différenciez ou passez au logarithme si nécessaire.', 'fiche' => 'stationnarite'],
                    ['title' => 'Lire l’autocorrélation', 'description' => 'L’ACF et la PACF indiquent la mémoire de la série et orientent le choix d’un modèle ARIMA.', 'fiche' => 'autocorrelation-acf-pacf'],
                    ['title' => 'Mettre en place une validation dans le temps', 'description' => 'Gardez les dernières périodes pour le test et comparez toujours à la prévision naïve saisonnière.', 'fiche' => 'evaluer-prevision'],
                    ['title' => 'Ajuster un lissage exponentiel', 'description' => 'Holt-Winters est une première méthode solide pour une série avec tendance et saisonnalité.', 'fiche' => 'lissage-exponentiel'],
                    ['title' => 'Ajuster un modèle SARIMA', 'description' => 'Estimez le modèle, vérifiez que les résidus ne contiennent plus d’autocorrélation, puis comparez au lissage.', 'fiche' => 'arima-sarima'],
                    ['title' => 'Prévoir et communiquer l’incertitude', 'description' => 'Présentez la prévision avec son intervalle, l’erreur mesurée sur le test et les hypothèses qui la rendent valable.', 'fiche' => 'rediger-resultats'],
                ],
            ],
            [
                'slug' => 'comparer-groupes',
                'problem_type' => 'comparaison',
                'title' => 'Comparer des groupes',
                'summary' => 'Savoir si une mesure diffère vraiment entre deux groupes ou plus, et de combien.',
                'models' => [
                    ['name' => 'Test t de Welch ou ANOVA', 'reason' => 'Les tests de référence pour comparer des moyennes quand la distribution est proche de la normale.'],
                    ['name' => 'Mann-Whitney ou Kruskal-Wallis', 'reason' => 'Les alternatives non paramétriques quand les hypothèses ne tiennent pas.'],
                    ['name' => 'Khi-deux d’indépendance', 'reason' => 'Pour comparer des proportions entre groupes.'],
                ],
                'metrics' => [
                    ['key' => 'effect_size', 'name' => 'Taille d’effet', 'description' => 'Dit si la différence est importante, pas seulement si elle existe.'],
                    ['key' => 'p_value', 'name' => 'p-value', 'description' => 'Mesure la compatibilité des données avec l’absence de différence.'],
                    ['key' => 'confidence_interval', 'name' => 'Intervalle de confiance', 'description' => 'Donne la fourchette plausible de la différence.'],
                ],
                'steps' => [
                    ['title' => 'Charger le fichier CSV', 'description' => 'Lisez le fichier et repérez la colonne qui définit les groupes et la colonne mesurée.', 'fiche' => 'charger-csv'],
                    ['title' => 'Afficher et décrire le tableau', 'description' => 'Vérifiez les types, les valeurs manquantes et l’effectif de chaque groupe.', 'fiche' => 'premier-contact-dataset'],
                    ['title' => 'Résumer chaque groupe', 'description' => 'Calculez moyenne, médiane et écart-type par groupe : c’est la différence que le test va juger.', 'fiche' => 'agreger-grouper'],
                    ['title' => 'Visualiser les groupes', 'description' => 'Des boîtes à moustaches côte à côte montrent l’écart, la dispersion et les valeurs extrêmes.', 'fiche' => 'histogramme-densite-boxplot'],
                    ['title' => 'Choisir le test', 'description' => 'Selon le type de mesure, le nombre de groupes et l’appariement, l’arbre de décision indique le test adapté.', 'fiche' => 'quel-test-choisir'],
                    ['title' => 'Vérifier les hypothèses', 'description' => 'Contrôlez la normalité des résidus et l’égalité des variances avant un test paramétrique.', 'fiche' => 'tests-normalite'],
                    ['title' => 'Réaliser le test', 'description' => 'Lancez le test t ou l’ANOVA, ou leur version non paramétrique si les hypothèses ne tiennent pas.', 'fiche' => 'anova'],
                    ['title' => 'Localiser les différences', 'description' => 'Avec plus de deux groupes, des comparaisons post-hoc corrigées disent quels groupes diffèrent.', 'fiche' => 'tests-multiples'],
                    ['title' => 'Mesurer l’ampleur de la différence', 'description' => 'Une taille d’effet et un intervalle de confiance disent si la différence compte en pratique.', 'fiche' => 'taille-effet'],
                    ['title' => 'Rédiger le résultat', 'description' => 'Écrivez la phrase type : test, statistique, degrés de liberté, p-value, taille d’effet et conclusion en mots simples.', 'fiche' => 'rediger-resultats'],
                ],
            ],
        ];
    }
}
