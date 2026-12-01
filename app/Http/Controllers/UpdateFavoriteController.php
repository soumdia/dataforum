<?php

namespace App\Http\Controllers;

use App\Models\Fiche;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UpdateFavoriteController extends Controller
{
    public function __invoke(Request $request, Fiche $fiche): RedirectResponse
    {
        $validated = $request->validate([
            'favorited' => ['required', 'boolean'],
        ]);
        abort_unless($fiche->status === 'publie', 404);

        if (filter_var($validated['favorited'], FILTER_VALIDATE_BOOLEAN)) {
            $request->user()->favoriteFiches()->syncWithoutDetaching([$fiche->id]);
            $message = 'La fiche a été ajoutée à vos favoris.';
        } else {
            $request->user()->favoriteFiches()->detach($fiche->id);
            $message = 'La fiche a été retirée de vos favoris.';
        }

        return redirect()
            ->route('fiches.show', $fiche)
            ->with('status', $message);
    }
}
