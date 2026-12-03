<?php

namespace App\Http\Controllers;

use App\Models\Fiche;
use App\Models\Projet;
use App\Support\Datasets;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProjetController extends Controller
{
    public function index(): View
    {
        $projets = Projet::query()->withCount('etapes')->orderBy('position')->get();

        return view('projets.index', compact('projets'));
    }

    public function show(Request $request, Projet $projet): View
    {
        $projet->load('etapes');

        $slugs = $projet->etapes->pluck('fiche_slugs')->flatten()->filter()->unique()->values();
        $fiches = Fiche::query()->published()->whereIn('slug', $slugs)->get(['id', 'slug', 'title'])->keyBy('slug');
        $dataset = Datasets::find($projet->dataset);
        $language = in_array($request->user()->preferred_language, ['python', 'r'], true)
            ? $request->user()->preferred_language
            : 'python';

        return view('projets.show', compact('projet', 'fiches', 'dataset', 'language'));
    }

    public function script(Projet $projet, string $langage): Response
    {
        abort_unless(in_array($langage, ['python', 'r'], true), 404);
        $projet->load('etapes');

        $extension = $langage === 'python' ? 'py' : 'R';

        return response($projet->fullScript($langage), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$projet->slug.'.'.$extension.'"',
        ]);
    }

    public function datasets(): View
    {
        $datasets = Datasets::all();
        $projets = Projet::query()->get(['slug', 'title', 'dataset'])->groupBy('dataset');

        return view('datasets.index', compact('datasets', 'projets'));
    }
}
