<?php

namespace App\Http\Controllers;

use App\Models\Parcours;
use App\Models\ParcoursEtape;
use App\Models\ParcoursProgression;
use App\Models\Projet;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ParcoursController extends Controller
{
    private const PRIORITY_OPTIONS = [
        'classification' => [
            'f1_macro' => 'F1 macro : équilibrer précision et rappel entre les classes',
            'balanced_accuracy' => 'Exactitude équilibrée : tenir compte des classes rares',
            'precision' => 'Précision : limiter les fausses alertes',
            'recall' => 'Rappel : repérer un maximum de cas positifs',
        ],
        'regression' => [
            'mae' => 'MAE : mesurer une erreur moyenne facile à interpréter',
            'rmse' => 'RMSE : pénaliser davantage les grandes erreurs',
            'r2' => 'R² : comparer la variance expliquée à une référence',
        ],
        'clustering' => [
            'silhouette' => 'Silhouette : comparer cohésion et séparation des groupes',
            'stability' => 'Stabilité : vérifier si les groupes résistent aux changements',
            'interpretation' => 'Interprétabilité : vérifier que les groupes sont utiles au métier',
        ],
        'anomaly' => [
            'precision_recall' => 'Précision et rappel : évaluer les anomalies si des exemples sont étiquetés',
            'top_k' => 'Précision dans les K premières alertes : prioriser une capacité de revue limitée',
            'review_rate' => 'Taux d’alertes à examiner : maîtriser le volume envoyé aux équipes',
        ],
        'prevision' => [
            'mae' => 'MAE : une erreur moyenne dans l’unité de la série',
            'rmse' => 'RMSE : pénaliser les grosses erreurs de prévision',
            'mape' => 'MAPE : une erreur en pourcentage, facile à comparer',
        ],
        'comparaison' => [
            'effect_size' => 'Taille d’effet : savoir si la différence compte en pratique',
            'p_value' => 'p-value : savoir si la différence peut être due au hasard',
            'confidence_interval' => 'Intervalle de confiance : connaître la fourchette de la différence',
        ],
    ];

    /**
     * Type de projet complet qui illustre chaque parcours.
     */
    private const PROJECT_TYPES = [
        'classification' => 'classification',
        'regression' => 'regression',
        'clustering' => 'segmentation',
        'prevision' => 'prevision',
        'comparaison' => 'statistique',
    ];

    public function index(Request $request): View
    {
        $selectedObjective = $request->query('objectif');

        if (! is_string($selectedObjective) || ! array_key_exists($selectedObjective, self::PRIORITY_OPTIONS)) {
            $selectedObjective = null;
        }

        return view('parcours.index', [
            'parcours' => Parcours::query()->orderBy('title')->get(),
            'priorityOptions' => self::PRIORITY_OPTIONS,
            'selectedObjective' => $selectedObjective,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $allPriorities = collect(self::PRIORITY_OPTIONS)
            ->flatMap(fn (array $options): array => array_keys($options))
            ->unique()
            ->values()
            ->all();

        $answers = $request->validate([
            'problem_type' => ['required', Rule::in(array_keys(self::PRIORITY_OPTIONS))],
            'labels_known' => ['required', Rule::in(['oui', 'non', 'inconnu'])],
            'priority' => ['required', Rule::in($allPriorities)],
        ]);

        if (! array_key_exists($answers['priority'], self::PRIORITY_OPTIONS[$answers['problem_type']])) {
            throw ValidationException::withMessages([
                'priority' => 'Choisissez un critère adapté au type de problème sélectionné.',
            ]);
        }

        $parcours = Parcours::query()
            ->where('problem_type', $answers['problem_type'])
            ->firstOrFail();

        ParcoursProgression::query()->updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'parcours_id' => $parcours->id,
            ],
            ['answers' => $answers],
        );

        return redirect()->route('parcours.show', $parcours->slug);
    }

    public function show(Parcours $parcours): View|RedirectResponse
    {
        $progression = ParcoursProgression::query()
            ->where('user_id', auth()->id())
            ->where('parcours_id', $parcours->id)
            ->first();

        if ($progression === null) {
            return redirect()->route('parcours.index');
        }

        $steps = $parcours->steps()->with('fiche')->get();
        $completedStepIds = $progression->completedSteps()
            ->wherePivotNotNull('completed_at')
            ->pluck('parcours_etapes.id')
            ->all();
        $priority = self::PRIORITY_OPTIONS[$parcours->problem_type][$progression->answers['priority']];

        return view('parcours.show', [
            'parcours' => $parcours,
            'progression' => $progression,
            'steps' => $steps,
            'completedStepIds' => $completedStepIds,
            'priority' => $priority,
            'labelsGuidance' => $this->labelsGuidance(
                $parcours->problem_type,
                $progression->answers['labels_known'],
            ),
            'projet' => isset(self::PROJECT_TYPES[$parcours->problem_type])
                ? Projet::query()->where('problem_type', self::PROJECT_TYPES[$parcours->problem_type])->orderBy('position')->first()
                : null,
        ]);
    }

    public function updateStep(Request $request, Parcours $parcours, ParcoursEtape $etape): RedirectResponse
    {
        $validated = $request->validate([
            'completed' => ['required', 'boolean'],
        ]);
        $step = $parcours->steps()->whereKey($etape->id)->firstOrFail();
        $progression = ParcoursProgression::query()
            ->where('user_id', $request->user()->id)
            ->where('parcours_id', $parcours->id)
            ->firstOrFail();

        if (filter_var($validated['completed'], FILTER_VALIDATE_BOOLEAN)) {
            $progression->completedSteps()->syncWithoutDetaching([
                $step->id => ['completed_at' => now()],
            ]);
        } else {
            $progression->completedSteps()->updateExistingPivot($step->id, [
                'completed_at' => null,
            ]);
        }

        $completedCount = DB::table('parcours_progression_etape')
            ->where('parcours_progression_id', $progression->id)
            ->whereNotNull('completed_at')
            ->count();
        $totalSteps = $parcours->steps()->count();

        $progression->update([
            'completed_at' => $totalSteps > 0 && $completedCount === $totalSteps ? now() : null,
        ]);

        return redirect()
            ->route('parcours.show', $parcours->slug)
            ->with('status', 'Votre progression a été enregistrée.');
    }

    private function labelsGuidance(string $problemType, string $labelsKnown): string
    {
        if ($problemType === 'prevision') {
            return 'Ici, la cible est la série elle-même : les valeurs passées servent à prévoir les suivantes. Ne mélangez jamais l’ordre des périodes et gardez les dernières pour le test.';
        }

        if ($problemType === 'comparaison') {
            return 'Vérifiez que chaque observation appartient à un seul groupe, ou que les mesures sont appariées (avant et après sur les mêmes personnes) : le choix du test en dépend.';
        }

        if (in_array($problemType, ['classification', 'regression'], true)) {
            return match ($labelsKnown) {
                'oui' => 'Gardez la cible séparée des variables utilisées pour apprendre et réservez des observations pour une évaluation indépendante.',
                'non' => 'Il manque une cible connue : un modèle supervisé ne peut pas apprendre ni être évalué correctement sans exemples annotés. Faites annoter un échantillon ou reformulez l’objectif.',
                default => 'Commencez par repérer et valider la variable cible avant de choisir un modèle supervisé.',
            };
        }

        return match ($labelsKnown) {
            'oui' => 'N’utilisez pas les étiquettes pour ajuster un modèle non supervisé ; gardez-les de côté pour une évaluation externe.',
            'non' => 'Vous pouvez commencer sans étiquettes, mais vérifiez les alertes ou groupes avec le contexte métier avant d’en tirer une conclusion.',
            default => 'Vérifiez si des étiquettes fiables existent : elles peuvent servir à évaluer les résultats sans guider l’apprentissage non supervisé.',
        };
    }
}
