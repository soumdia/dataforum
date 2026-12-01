<?php

namespace App\Http\Controllers;

use App\Models\GlossaryTerm;
use App\Services\GlossarySearchService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class GlossaryController extends Controller
{
    public function index(Request $request, GlossarySearchService $searchService): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
        ]);
        $query = trim($validated['q'] ?? '');
        $terms = $query === '' ? $searchService->all() : $searchService->search($query);

        return view('glossary.index', compact('query', 'terms'));
    }

    public function show(GlossaryTerm $term): View
    {
        $term->load(['fiches' => fn ($query) => $query->where('fiches.status', 'publie')]);

        return view('glossary.show', compact('term'));
    }
}
