<?php

namespace App\Http\Controllers;

use App\Models\Fiche;
use App\Models\ReadingHistory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class FicheController extends Controller
{
    public function index(): View
    {
        $fiches = Fiche::query()
            ->published()
            ->with('taxonomies')
            ->orderBy('title')
            ->paginate(12);

        return view('fiches.index', compact('fiches'));
    }

    public function show(Request $request, Fiche $fiche): View
    {
        if ($fiche->status !== 'publie' && ! $request->user()->can('review-submissions')) {
            abort(404);
        }

        $isFavorite = false;
        if ($fiche->status === 'publie') {
            $history = ReadingHistory::query()->firstOrNew([
                'user_id' => $request->user()->id,
                'fiche_id' => $fiche->id,
            ]);
            $history->views = (int) $history->views + 1;
            $history->last_read_at = now();
            $history->save();
            $isFavorite = $request->user()->favoriteFiches()->whereKey($fiche->id)->exists();
        }

        $fiche->load([
            'variants.explanations',
            'variants.parameters',
            'taxonomies',
            'glossaryTerms',
            'previousFiches',
            'nextFiches',
            'alternativeFiches',
        ]);

        $variants = $fiche->variants->sortBy('position')->values();
        $variant = $variants->firstWhere('slug', (string) $request->query('variante'))
            ?? $variants->firstWhere('language', auth()->user()->preferred_language)
            ?? $variants->first();

        // Plusieurs variantes peuvent exister pour un même langage (référence + contributions).
        $languageVariants = $variant
            ? $variants->where('language', $variant->language)->values()
            : collect();
        $languageTabs = $variants->unique('language')->values();

        return view('fiches.show', compact('fiche', 'variant', 'isFavorite', 'languageVariants', 'languageTabs'));
    }
}
