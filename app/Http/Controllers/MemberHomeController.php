<?php

namespace App\Http\Controllers;

use App\Models\Fiche;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class MemberHomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $favorites = $user->favoriteFiches()
            ->published()
            ->with('taxonomies')
            ->orderBy('title')
            ->get();
        $readingHistory = $user->readingHistories()
            ->with(['fiche' => fn ($query) => $query->published()])
            ->latest('last_read_at')
            ->limit(8)
            ->get()
            ->filter(fn ($entry): bool => $entry->fiche !== null)
            ->values();
        $progressions = $user->parcoursProgressions()
            ->with(['parcours', 'completedSteps'])
            ->latest('updated_at')
            ->limit(5)
            ->get()
            ->filter(fn ($progression): bool => $progression->parcours !== null)
            ->values();

        $featuredFiches = Fiche::query()
            ->published()
            ->whereNotNull('featured_at')
            ->with('taxonomies')
            ->latest('featured_at')
            ->limit(6)
            ->get();
        $recentFiches = Fiche::query()
            ->published()
            ->whereNotIn('id', $featuredFiches->modelKeys())
            ->with('taxonomies')
            ->latest('reviewed_at')
            ->limit(3)
            ->get();

        return view('member.home', compact('favorites', 'readingHistory', 'progressions', 'featuredFiches', 'recentFiches'));
    }
}
