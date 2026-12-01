<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Fiche;
use App\Models\Soumission;
use App\Models\Variante;
use App\Notifications\SubmissionReviewed;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CommitteeSubmissionController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $statuses = [
            Soumission::STATUS_PENDING,
            Soumission::STATUS_CORRECTIONS,
            Soumission::STATUS_PUBLISHED,
            Soumission::STATUS_REJECTED,
        ];

        $myDomainIds = $request->user()->committeeDomains()->pluck('taxonomies.id')->all();
        $onlyMine = $request->boolean('mon_domaine') && $myDomainIds !== [];

        $soumissions = Soumission::query()
            ->with(['author', 'targetFiche', 'domain'])
            ->when(in_array($status, $statuses, true), fn ($query) => $query->where('status', $status))
            ->when($onlyMine, fn ($query) => $query->whereIn('domain_taxonomy_id', $myDomainIds))
            ->when($myDomainIds !== [], fn ($query) => $query->orderByRaw(
                'CASE WHEN domain_taxonomy_id IN ('.implode(', ', array_fill(0, count($myDomainIds), '?')).') THEN 0 ELSE 1 END',
                $myDomainIds,
            ))
            ->latest('submitted_at')
            ->paginate(20)
            ->withQueryString();

        return view('committee.submissions.index', compact('soumissions', 'status', 'statuses', 'myDomainIds', 'onlyMine'));
    }

    public function show(Soumission $soumission): View
    {
        $soumission->load(['author', 'targetFiche', 'publishedFiche', 'comments.author']);

        return view('committee.submissions.show', compact('soumission'));
    }

    public function review(Request $request, Soumission $soumission): RedirectResponse
    {
        $decision = $request->input('decision');
        $validated = $request->validate([
            'decision' => ['required', Rule::in(['valider', 'corrections', 'refuser'])],
            'comment' => [
                Rule::requiredIf(in_array($decision, ['corrections', 'refuser'], true)),
                'nullable',
                'string',
                'min:10',
                'max:5000',
            ],
        ]);

        $reviewer = $request->user();
        $soumission = DB::transaction(function () use ($soumission, $reviewer, $validated): Soumission {
            $locked = Soumission::query()->lockForUpdate()->findOrFail($soumission->id);

            abort_unless($locked->author_id !== $reviewer->id, 403, 'Vous ne pouvez pas examiner votre propre contribution.');
            abort_unless(
                in_array($locked->status, [Soumission::STATUS_PENDING, Soumission::STATUS_CORRECTIONS], true),
                409,
                'Cette contribution a déjà reçu une décision définitive.',
            );

            $now = now();
            $publishedFicheId = null;
            $status = match ($validated['decision']) {
                'valider' => Soumission::STATUS_PUBLISHED,
                'corrections' => Soumission::STATUS_CORRECTIONS,
                default => Soumission::STATUS_REJECTED,
            };

            if ($validated['decision'] === 'valider') {
                $publishedFicheId = $this->publish($locked, $now)->id;
            }

            $locked->update([
                'status' => $status,
                'published_fiche_id' => $publishedFicheId,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => $now,
            ]);

            if (filled($validated['comment'] ?? null)) {
                $locked->comments()->create([
                    'user_id' => $reviewer->id,
                    'decision' => $validated['decision'],
                    'body' => $validated['comment'],
                ]);
            }

            return $locked->fresh(['author', 'targetFiche']);
        });

        $comment = $validated['comment'] ?? null;
        $soumission->author->notify(new SubmissionReviewed($soumission, $comment));
        ActivityLog::record('soumission.'.$validated['decision'], $soumission, $soumission->title ?? $soumission->targetFiche?->title, $comment);

        return redirect()
            ->route('committee.submissions.show', $soumission)
            ->with('status', 'La décision a été enregistrée et l’auteur a été notifié.');
    }

    private function publish(Soumission $soumission, mixed $reviewedAt): Fiche
    {
        $content = $soumission->content;

        if ($soumission->type === 'nouvelle') {
            $title = $soumission->title;

            abort_unless(is_string($title) && $title !== '', 409, 'Le titre de la fiche est manquant.');

            $fiche = Fiche::query()->create([
                'slug' => $this->uniqueSlug($title),
                'title' => $title,
                'summary' => $content['summary'],
                'principle' => $content['principle'],
                'when_to_use' => $content['when_to_use'],
                'when_to_avoid' => $content['when_to_avoid'],
                'result_reading' => $content['result_reading'],
                'report_sentence' => $content['report_sentence'] ?? null,
                'common_errors' => $content['common_errors'],
                'level' => $content['level'],
                'status' => 'publie',
                'reviewed_at' => $reviewedAt,
            ]);

            if ($soumission->domain_taxonomy_id) {
                $fiche->taxonomies()->syncWithoutDetaching([$soumission->domain_taxonomy_id]);
            }
        } else {
            $fiche = Fiche::query()
                ->where('status', 'publie')
                ->lockForUpdate()
                ->findOrFail($soumission->target_fiche_id);
        }

        $variant = Variante::query()->create([
            'fiche_id' => $fiche->id,
            'slug' => 'contribution-'.$soumission->id.'-'.$this->slugPart($content['language']),
            // Même convention que le contenu de référence (« python » / « r ») pour les onglets et préférences.
            'language' => $this->slugPart($content['language']),
            'libraries' => $content['libraries'],
            'code' => $content['code'],
            'sample_output' => $content['sample_output'] ?? null,
            'position' => (int) $fiche->variants()->max('position') + 1,
        ]);

        $lineCount = max(1, substr_count($content['code'], "\n") + 1);
        $variant->explanations()->create([
            'title' => 'Comprendre cet exemple',
            'explanation' => $content['explanation'],
            'line_start' => 1,
            'line_end' => $lineCount,
            'position' => 0,
        ]);

        foreach ($content['parameters'] ?? [] as $parameter) {
            $variant->parameters()->create($parameter);
        }

        return $fiche;
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $base = $base !== '' ? $base : 'fiche';
        $slug = $base;
        $suffix = 2;

        while (Fiche::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    private function slugPart(string $language): string
    {
        return strtolower($language) === 'python' ? 'python' : 'r';
    }
}
