<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UpdatePreferencesController extends Controller
{
    public function __invoke(Request $request): RedirectResponse|JsonResponse
    {
        $preferences = $request->validate([
            'theme' => ['sometimes', 'required', Rule::in(['system', 'light', 'dark'])],
            'preferred_language' => ['sometimes', 'required', Rule::in(['python', 'r'])],
            'explanation_level' => ['sometimes', 'required', Rule::in(['debutant', 'essentiel'])],
        ]);

        abort_if($preferences === [], 422, 'Aucune préférence à enregistrer.');

        $request->user()->fill($preferences)->save();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Préférences enregistrées.']);
        }

        return back()->with('status', 'Préférences enregistrées.');
    }
}
