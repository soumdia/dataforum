<?php

namespace App\Http\Controllers;

use App\Models\Taxonomy;
use Illuminate\Contracts\View\View;

class CategoryController extends Controller
{
    /**
     * Libellés des familles de catégories, dans l’ordre d’affichage.
     *
     * @var array<string, array{label: string, intro: string, icon: string}>
     */
    public const TYPES = [
        'objectif' => [
            'label' => 'Par objectif',
            'intro' => 'Ce que vous cherchez à obtenir : prédire une catégorie, résumer des variables, former des groupes.',
            'icon' => 'target',
        ],
        'etape' => [
            'label' => 'Par étape du projet',
            'intro' => 'Où vous en êtes : explorer, préparer, entraîner ou évaluer.',
            'icon' => 'git-branch',
        ],
        'outil' => [
            'label' => 'Par outil',
            'intro' => 'La librairie ou le langage que vous utilisez.',
            'icon' => 'code-2',
        ],
        'domaine' => [
            'label' => 'Par domaine',
            'intro' => 'Le grand domaine de la data science concerné.',
            'icon' => 'layers',
        ],
    ];

    public function index(): View
    {
        $groups = Taxonomy::query()
            ->whereIn('type', array_keys(self::TYPES))
            ->withCount(['fiches' => fn ($query) => $query->published()])
            ->orderBy('name')
            ->get()
            ->groupBy('type');

        $sections = collect(self::TYPES)
            ->map(fn (array $meta, string $type) => $meta + ['type' => $type, 'items' => $groups->get($type, collect())])
            ->filter(fn (array $section) => $section['items']->isNotEmpty())
            ->values();

        return view('categories.index', compact('sections'));
    }

    public function show(Taxonomy $taxonomy): View
    {
        abort_unless(array_key_exists($taxonomy->type, self::TYPES), 404);

        $fiches = $taxonomy->fiches()
            ->published()
            ->with('taxonomies')
            ->orderBy('title')
            ->paginate(12);

        $siblings = Taxonomy::query()
            ->where('type', $taxonomy->type)
            ->whereKeyNot($taxonomy->id)
            ->whereHas('fiches', fn ($query) => $query->published())
            ->orderBy('name')
            ->get();

        $typeMeta = self::TYPES[$taxonomy->type];

        return view('categories.show', compact('taxonomy', 'fiches', 'siblings', 'typeMeta'));
    }
}
