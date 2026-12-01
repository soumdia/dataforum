<?php

namespace App\Http\Controllers;

use App\Models\Fiche;
use App\Models\FicheReport;
use App\Services\AdminAlerts;
use App\Services\ConfidentialityScanner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class FicheReportController extends Controller
{
    public function store(Request $request, Fiche $fiche, ConfidentialityScanner $scanner): RedirectResponse
    {
        abort_unless($fiche->status === 'publie', 404);

        $validated = $request->validate([
            'kind' => ['required', Rule::in(array_keys(FicheReport::KINDS))],
            'section' => ['required', Rule::in(array_keys(FicheReport::SECTIONS))],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'kind.required' => 'Choisissez le type de problème.',
            'section.required' => 'Indiquez la partie de la fiche concernée.',
            'message.required' => 'Décrivez le problème en quelques mots.',
            'message.min' => 'Décrivez le problème en au moins 10 caractères.',
            'message.max' => 'Votre description ne doit pas dépasser 2 000 caractères.',
        ]);

        if ($scanner->findings($validated['message']) !== []) {
            throw ValidationException::withMessages([
                'message' => 'Votre message contient une donnée sensible (clé, mot de passe, e-mail, adresse IP ou chemin de fichier). Retirez-la avant d’envoyer.',
            ])->errorBag('report');
        }

        $alreadyOpen = FicheReport::query()
            ->open()
            ->where('fiche_id', $fiche->id)
            ->where('user_id', $request->user()->id)
            ->count();

        if ($alreadyOpen >= 3) {
            throw ValidationException::withMessages([
                'message' => 'Vous avez déjà trois signalements en attente sur cette fiche. Le comité les examine avant d’en recevoir d’autres.',
            ])->errorBag('report');
        }

        $report = FicheReport::create($validated + [
            'fiche_id' => $fiche->id,
            'user_id' => $request->user()->id,
            'status' => 'ouvert',
        ]);

        app(AdminAlerts::class)->newReport($report->setRelation('fiche', $fiche));

        return redirect()
            ->to(route('fiches.show', $fiche).'#signaler')
            ->with('status', 'Merci, votre signalement a été transmis au comité de validation.');
    }
}
