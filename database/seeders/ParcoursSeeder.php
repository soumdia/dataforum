<?php

namespace Database\Seeders;

use App\Models\Fiche;
use App\Models\Parcours;
use Illuminate\Database\Seeder;

class ParcoursSeeder extends Seeder
{
    public function run(): void
    {
        $definitions = [
            [
                'slug' => 'classification',
                'problem_type' => 'classification',
                'title' => 'Prédire une catégorie',
                'summary' => 'Attribuer une classe connue à chaque observation, par exemple un statut ou une espèce.',
                'models' => [
                    ['name' => 'Régression logistique', 'reason' => 'Une référence claire pour une classification à classes connues.'],
                    ['name' => 'Forêt aléatoire', 'reason' => 'Une comparaison robuste pour des relations non linéaires sur des données tabulaires.'],
                    ['name' => 'Arbre de décision', 'reason' => 'Un modèle de comparaison plus facile à expliquer.'],
                ],
                'metrics' => [
                    ['key' => 'f1_macro', 'name' => 'F1 macro', 'description' => 'Moyenne le F1 de chaque classe avec le même poids.'],
                    ['key' => 'balanced_accuracy', 'name' => 'Exactitude équilibrée', 'description' => 'Utile lorsque les classes ont des tailles différentes.'],
                    ['key' => 'precision', 'name' => 'Précision', 'description' => 'Parmi les cas signalés, quelle proportion est correcte ?'],
                    ['key' => 'recall', 'name' => 'Rappel', 'description' => 'Parmi les cas positifs réels, quelle proportion est détectée ?'],
                ],
                'steps' => [
                    ['title' => 'Définir la cible et les classes', 'description' => 'Vérifiez ce que chaque classe signifie, les erreurs coûteuses et la fréquence de chaque classe.', 'fiche' => 'donnees-desequilibrees'],
                    ['title' => 'Préparer un test indépendant', 'description' => 'Séparez les données avant tout apprentissage ; utilisez un découpage stratifié si les classes sont déséquilibrées.', 'fiche' => 'separation-entrainement-test'],
                    ['title' => 'Construire une première référence', 'description' => 'Commencez par un modèle simple, puis comparez-le à une méthode plus flexible.', 'fiche' => 'regression-logistique'],
                    ['title' => 'Comparer les erreurs par classe', 'description' => 'Lisez la matrice de confusion et la métrique choisie ; ne vous limitez pas à l’exactitude.', 'fiche' => 'random-forest'],
                    ['title' => 'Documenter les limites', 'description' => 'Décrivez le jeu de test, les classes mal reconnues et les limites de généralisation.', 'fiche' => 'validation-croisee'],
                ],
            ],
            [
                'slug' => 'regression',
                'problem_type' => 'regression',
                'title' => 'Prédire une valeur',
                'summary' => 'Estimer une quantité numérique, comme un prix, une durée ou une mesure.',
                'models' => [
                    ['name' => 'Régression linéaire', 'reason' => 'Une référence interprétable pour une relation approximativement linéaire.'],
                    ['name' => 'Forêt aléatoire de régression', 'reason' => 'Une comparaison non linéaire pour des données tabulaires.'],
                    ['name' => 'Gradient boosting', 'reason' => 'Une méthode à comparer lorsque les relations sont complexes.'],
                ],
                'metrics' => [
                    ['key' => 'mae', 'name' => 'MAE', 'description' => 'Erreur absolue moyenne, exprimée dans l’unité de la cible.'],
                    ['key' => 'rmse', 'name' => 'RMSE', 'description' => 'Pénalise davantage les grandes erreurs que la MAE.'],
                    ['key' => 'r2', 'name' => 'R²', 'description' => 'Compare la variance expliquée à une référence constante ; ce n’est pas une erreur dans l’unité métier.'],
                ],
                'steps' => [
                    ['title' => 'Définir la quantité à estimer', 'description' => 'Vérifiez l’unité, la période de mesure et les valeurs impossibles de la cible.', 'fiche' => 'premier-contact-dataset'],
                    ['title' => 'Séparer entraînement et test', 'description' => 'Figez un test représentatif avant d’ajuster le modèle ; respectez l’ordre du temps pour des données temporelles.', 'fiche' => 'separation-entrainement-test'],
                    ['title' => 'Établir une référence simple', 'description' => 'Comparez d’abord à une prédiction naïve, puis à une régression linéaire.', 'fiche' => 'regression-lineaire-simple'],
                    ['title' => 'Examiner les erreurs', 'description' => 'Comparez MAE et RMSE, inspectez les résidus et recherchez des erreurs systématiques selon les sous-groupes.', 'fiche' => 'metriques-regression'],
                    ['title' => 'Rapporter dans l’unité métier', 'description' => 'Précisez la période, le jeu de test et l’erreur typique ; ne présentez pas R² seul.', 'fiche' => 'diagnostic-regression'],
                ],
            ],
            [
                'slug' => 'clustering',
                'problem_type' => 'clustering',
                'title' => 'Découvrir des groupes',
                'summary' => 'Regrouper des observations similaires sans cible connue, puis interpréter les groupes.',
                'models' => [
                    ['name' => 'K-means', 'reason' => 'Un premier essai pour des groupes compacts et des variables numériques mises à l’échelle.'],
                    ['name' => 'Clustering hiérarchique', 'reason' => 'Permet d’explorer les rapprochements à plusieurs niveaux.'],
                    ['name' => 'DBSCAN', 'reason' => 'Peut repérer des groupes de formes variées et laisser certaines observations isolées.'],
                ],
                'metrics' => [
                    ['key' => 'silhouette', 'name' => 'Silhouette', 'description' => 'Évalue cohésion et séparation selon la distance choisie.'],
                    ['key' => 'stability', 'name' => 'Stabilité', 'description' => 'Vérifie si des choix raisonnables de données ou de paramètres conservent les groupes.'],
                    ['key' => 'interpretation', 'name' => 'Interprétabilité', 'description' => 'Vérifie que les profils obtenus sont compréhensibles et utiles au besoin initial.'],
                ],
                'steps' => [
                    ['title' => 'Formuler l’usage des groupes', 'description' => 'Définissez la décision que les groupes doivent éclairer ; un clustering ne crée pas automatiquement des catégories utiles.'],
                    ['title' => 'Préparer les variables et les distances', 'description' => 'Traitez les valeurs manquantes, choisissez les variables pertinentes et mettez les échelles en cohérence.', 'fiche' => 'mise-a-echelle'],
                    ['title' => 'Comparer plusieurs partitions', 'description' => 'Testez quelques méthodes et paramètres ; K-means suppose notamment des groupes plutôt compacts.', 'fiche' => 'k-means'],
                    ['title' => 'Évaluer sans métrique unique', 'description' => 'Croisez silhouette, stabilité et inspection des profils ; une valeur élevée ne prouve pas l’utilité métier.', 'fiche' => 'cah'],
                    ['title' => 'Décrire et valider les profils', 'description' => 'Résumez chaque groupe, recherchez les variables qui le caractérisent et confrontez l’interprétation au contexte.', 'fiche' => 'hcpc'],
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
                    ['name' => 'One-Class SVM', 'reason' => 'Apprend une frontière autour des observations considérées comme normales ; sensible à l’échelle et aux paramètres.'],
                ],
                'metrics' => [
                    ['key' => 'precision_recall', 'name' => 'Précision et rappel', 'description' => 'À privilégier si des anomalies de référence sont étiquetées.'],
                    ['key' => 'top_k', 'name' => 'Précision dans les K premières alertes', 'description' => 'Évalue la qualité des alertes que l’équipe peut réellement examiner.'],
                    ['key' => 'review_rate', 'name' => 'Taux d’alertes à examiner', 'description' => 'Aide à régler le volume de revue ; ce n’est pas une mesure de justesse.'],
                ],
                'steps' => [
                    ['title' => 'Définir ce qui est atypique', 'description' => 'Précisez les conséquences d’une alerte, la période concernée et le volume d’examen possible.'],
                    ['title' => 'Établir une référence normale', 'description' => 'Vérifiez la qualité des variables et évitez d’entraîner le détecteur sur des données déjà contaminées par des anomalies.', 'fiche' => 'premier-contact-dataset'],
                    ['title' => 'Comparer des scores d’anomalie', 'description' => 'Comparez une méthode d’isolement et une méthode locale ; examinez des exemples plutôt qu’un seuil seul.', 'fiche' => 'valeurs-aberrantes'],
                    ['title' => 'Choisir un seuil avec prudence', 'description' => 'Si des étiquettes existent, mesurez précision et rappel ; sinon, contrôlez le volume et faites valider un échantillon.', 'fiche' => 'matrice-confusion-metriques'],
                    ['title' => 'Organiser la revue humaine', 'description' => 'Conservez le score, les variables explicatives et la décision de revue pour améliorer le dispositif.'],
                ],
            ],
        ];

        foreach ($definitions as $definition) {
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
        }
    }
}
