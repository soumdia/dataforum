<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClearReadingHistoryController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $request->user()->readingHistories()->delete();

        return redirect()
            ->route('member.home')
            ->with('status', 'Votre historique de lecture a été supprimé.');
    }
}
