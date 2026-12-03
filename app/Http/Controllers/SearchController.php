<?php

namespace App\Http\Controllers;

use App\Models\Fiche;
use App\Models\Parcours;
use App\Models\Projet;
use App\Models\Taxonomy;
use App\Models\Variante;
use App\Services\FicheSearchService;
use App\Services\GlossarySearchService;
use App\Services\SearchSuggestionService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SearchController extends Controller
{
    public function index(
        Request $request,
        FicheSearchService $searchService,
        GlossarySearchService $glossarySearch,
        SearchSuggestionService $suggestionService,
    ): View {
        $libraries = Variante::query()
            ->whereHas('fiche', fn ($builder) => $builder->published())
            ->get()
            ->flatMap(fn (Variante $variante): array => $variante->libraries ?? [])
            ->unique()
            ->sort()
            ->values();
        $steps = Taxonomy::query()->where('type', 'etape')->orderBy('name')->get();
        $objectives = Taxonomy::query()->where('type', 'objectif')->orderBy('name')->get();
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'language' => ['nullable', Rule::in(['python', 'r'])],
            'library' => ['nullable', Rule::in($libraries->all())],
            'step' => ['nullable', Rule::in($steps->pluck('slug')->all())],
            'objective' => ['nullable', Rule::in($objectives->pluck('slug')->all())],
            'level' => ['nullable', Rule::in(['debutant', 'intermediaire', 'avance'])],
            'verified' => ['nullable', 'boolean'],
        ]);
        $query = trim($filters['q'] ?? '');
        $fiches = $searchService->search($query, $filters);
        $glossaryTerms = $glossarySearch->search($query, 8);
        $parcours = $this->searchParcours($query);
        $projets = $this->searchProjets($query);
        $didYouMean = [];
        $relatedFiches = collect();

        if ($query !== '' && $fiches->isEmpty()) {
            $didYouMean = $suggestionService->didYouMean($query);
            $relatedFiches = Fiche::query()
                ->published()
                ->with('taxonomies')
                ->latest('reviewed_at')
                ->limit(4)
                ->get();
        }

        return view('search.index', [
            'query' => $query,
            'filters' => $filters,
            'fiches' => $fiches,
            'glossaryTerms' => $glossaryTerms,
            'parcours' => $parcours,
            'projets' => $projets,
            'libraries' => $libraries,
            'steps' => $steps,
            'objectives' => $objectives,
            'didYouMean' => $didYouMean,
            'relatedFiches' => $relatedFiches,
        ]);
    }

    public function suggestions(
        Request $request,
        FicheSearchService $searchService,
        GlossarySearchService $glossarySearch,
    ): JsonResponse {
        $validated = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:120'],
        ]);
        $fiches = $searchService->search($validated['q'], [], 6);
        $glossaryTerms = $glossarySearch->search($validated['q'], 4);
        $parcours = $this->searchParcours($validated['q'], 4);
        $projets = $this->searchProjets($validated['q'], 3);

        return response()->json([
            'fiches' => $fiches->map(fn (Fiche $fiche): array => $this->present($fiche))->all(),
            'groups' => [
                'projets' => $projets->map(fn (Projet $projet): array => [
                    'title' => $projet->title,
                    'summary' => $projet->summary,
                    'url' => route('projets.show', $projet),
                ])->all(),
                'parcours' => $parcours->map(fn (Parcours $parcours): array => [
                    'title' => $parcours->title,
                    'summary' => $parcours->summary,
                    'url' => route('parcours.show', $parcours),
                ])->all(),
                'glossaire' => $glossaryTerms->map(fn ($term): array => [
                    'title' => $term->term,
                    'summary' => $term->definition,
                    'url' => route('glossary.show', $term),
                ])->all(),
            ],
            'results_url' => route('search.index', ['q' => $validated['q']]),
        ]);
    }

    private function searchProjets(string $query, int $limit = 6): Collection
    {
        $normalizedQuery = $this->normalize($query);

        if (mb_strlen($normalizedQuery) < 2) {
            return collect();
        }

        return Projet::query()
            ->orderBy('position')
            ->get()
            ->filter(fn (Projet $projet): bool => str_contains(
                $this->normalize($projet->title.' '.$projet->summary.' '.$projet->dataset.' '.implode(' ', $projet->skills ?? [])),
                $normalizedQuery,
            ))
            ->take($limit)
            ->values();
    }

    private function searchParcours(string $query, int $limit = 8): Collection
    {
        $normalizedQuery = $this->normalize($query);

        if (mb_strlen($normalizedQuery) < 2) {
            return collect();
        }

        return Parcours::query()
            ->get()
            ->filter(fn (Parcours $parcours): bool => str_contains(
                $this->normalize($parcours->title.' '.$parcours->summary),
                $normalizedQuery,
            ))
            ->take($limit)
            ->values();
    }

    private function normalize(string $value): string
    {
        return Str::of($value)
            ->lower()
            ->ascii()
            ->replaceMatches('/[^a-z0-9]+/', ' ')
            ->trim()
            ->toString();
    }

    private function present(Fiche $fiche): array
    {
        return [
            'title' => $fiche->title,
            'summary' => $fiche->summary,
            'level' => $fiche->level_label,
            'verified' => $fiche->reviewed_at !== null,
            'url' => route('fiches.show', $fiche),
        ];
    }
}
