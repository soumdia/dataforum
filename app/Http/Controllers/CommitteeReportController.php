<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\FicheReport;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CommitteeReportController extends Controller
{
    public function index(): View
    {
        $openReports = FicheReport::query()
            ->open()
            ->with(['fiche:id,slug,title', 'author:id,name'])
            ->oldest()
            ->get();

        $handledReports = FicheReport::query()
            ->where('status', '!=', 'ouvert')
            ->with(['fiche:id,slug,title', 'handler:id,name'])
            ->latest('handled_at')
            ->limit(20)
            ->get();

        return view('committee.reports.index', compact('openReports', 'handledReports'));
    }

    public function update(Request $request, FicheReport $report): RedirectResponse
    {
        abort_unless($report->status === 'ouvert', 409);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['traite', 'rejete'])],
            'resolution_note' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'resolution_note.required' => 'Expliquez en une phrase ce qui a été fait.',
            'resolution_note.min' => 'Expliquez en une phrase ce qui a été fait.',
        ]);

        $report->update($validated + [
            'handled_by' => $request->user()->id,
            'handled_at' => now(),
        ]);

        ActivityLog::record('signalement.'.$validated['status'], $report, $report->fiche?->title, $validated['resolution_note']);

        return redirect()
            ->route('committee.reports.index')
            ->with('status', 'Le signalement a été clôturé.');
    }
}
