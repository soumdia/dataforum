<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Fiche;
use App\Models\Variante;
use App\Services\ConfidentialityScanner;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CommitteeFicheReviewController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'status' => ['nullable', Rule::in(['brouillon', 'publie'])],
            'q' => ['nullable', 'string', 'max:120'],
            'partie' => ['nullable', 'string', 'max:160'],
        ]);
        $status = $validated['status'] ?? 'brouillon';
        $search = trim($validated['q'] ?? '');
        $part = $validated['partie'] ?? null;

        $parts = Fiche::query()->where('status', $status)->whereNotNull('program_part')
            ->distinct()->orderBy('program_part')->pluck('program_part');

        $myDomainIds = $request->user()->committeeDomains()->pluck('taxonomies.id')->all();

        $fiches = Fiche::query()
            ->where('status', $status)
            ->when($search !== '', fn ($query) => $query->where(fn ($inner) => $inner
                ->where('title', 'like', '%'.$search.'%')
                ->orWhere('slug', 'like', '%'.$search.'%')))
            ->when($part, fn ($query) => $query->where('program_part', $part))
            ->when($myDomainIds !== [], fn ($query) => $query->withExists([
                'taxonomies as in_my_domain' => fn ($taxonomies) => $taxonomies->whereIn('taxonomies.id', $myDomainIds),
            ])->orderByDesc('in_my_domain'))
            ->with(['latestRevision.reviewer', 'variants'])
            ->orderBy('title')
            ->paginate(12)
            ->withQueryString();

        return view('committee.fiches.index', compact('fiches', 'status', 'search', 'part', 'parts', 'myDomainIds'));
    }

    public function show(Fiche $fiche): View
    {
        $fiche->load([
            'taxonomies',
            'glossaryTerms',
            'variants.explanations',
            'variants.parameters',
            'revisions' => fn ($query) => $query->latest('reviewed_at')->latest('id'),
        ]);

        return view('committee.fiches.show', compact('fiche'));
    }

    public function edit(Fiche $fiche): View
    {
        abort_unless($fiche->status === 'brouillon', 404);

        $fiche->load(['variants.explanations', 'variants.parameters']);

        return view('committee.fiches.edit', compact('fiche'));
    }

    public function update(Request $request, Fiche $fiche, ConfidentialityScanner $scanner): RedirectResponse
    {
        abort_unless($fiche->status === 'brouillon', 409, 'Seules les fiches en brouillon peuvent être modifiées.');

        $this->assertConfidentiality($request, $scanner);
        $validated = $this->validateEditorialContent($request, $fiche);

        DB::transaction(function () use ($request, $fiche, $validated): void {
            $lockedFiche = Fiche::query()->lockForUpdate()->findOrFail($fiche->id);
            abort_unless($lockedFiche->status === 'brouillon', 409, 'Cette fiche n’est plus un brouillon.');

            $lockedFiche->revisions()->create([
                'reviewer_id' => $request->user()->id,
                'reviewer_name' => $request->user()->name,
                'decision' => 'modifiee',
                'reason' => $validated['reason'],
                'content_snapshot' => $this->snapshot($lockedFiche),
                'checklist' => null,
                'reviewed_at' => now(),
            ]);

            $lockedFiche->update([
                'title' => $validated['title'],
                'summary' => $validated['summary'],
                'principle' => $validated['principle'],
                'when_to_use' => $this->lines($validated['when_to_use']),
                'when_to_avoid' => $this->lines($validated['when_to_avoid']),
                'result_reading' => $validated['result_reading'],
                'report_sentence' => $validated['report_sentence'] ?? null,
                'common_errors' => $this->lines($validated['common_errors']),
                'level' => $validated['level'],
                'program_part' => $validated['program_part'] ?? null,
                'visualization' => $validated['visualization'] ?? null,
            ]);

            foreach ($validated['variants'] as $variantData) {
                /** @var Variante $variant */
                $variant = $lockedFiche->variants()->whereKey($variantData['id'])->firstOrFail();

                $variant->update([
                    'libraries' => $this->lines($variantData['libraries']),
                    'target_versions' => $this->lines($variantData['target_versions'] ?? ''),
                    'tested_versions' => $this->lines($variantData['tested_versions']),
                    'code' => $this->normalizeNewlines($variantData['code']),
                    'sample_output' => isset($variantData['sample_output'])
                        ? $this->normalizeNewlines($variantData['sample_output'])
                        : null,
                ]);

                foreach ($variantData['explanations'] ?? [] as $explanationData) {
                    $variant->explanations()->whereKey($explanationData['id'])->firstOrFail()->update([
                        'title' => $explanationData['title'],
                        'explanation' => $explanationData['explanation'],
                        'line_start' => (int) $explanationData['line_start'],
                        'line_end' => (int) $explanationData['line_end'],
                    ]);
                }

                foreach ($variantData['parameters'] ?? [] as $parameterData) {
                    $variant->parameters()->whereKey($parameterData['id'])->firstOrFail()->update([
                        'name' => $parameterData['name'],
                        'role' => $parameterData['role'],
                        'effect_if_increased' => $parameterData['effect_if_increased'],
                        'starting_value' => $parameterData['starting_value'] ?? null,
                    ]);
                }
            }
        });

        ActivityLog::record('fiche.modifier', $fiche, $fiche->fresh()->title, $validated['reason']);

        return redirect()
            ->route('committee.fiches.show', $fiche)
            ->with('status', 'Les corrections ont été enregistrées et l’ancienne version archivée.');
    }

    public function review(Request $request, Fiche $fiche): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', Rule::in(['valider', 'corrections'])],
            'reason' => ['required', 'string', 'min:10', 'max:5000'],
            'checks' => ['exclude_unless:decision,valider', 'required', 'array:code,pedagogy,limits,privacy'],
            'checks.code' => ['exclude_unless:decision,valider', 'required', 'accepted'],
            'checks.pedagogy' => ['exclude_unless:decision,valider', 'required', 'accepted'],
            'checks.limits' => ['exclude_unless:decision,valider', 'required', 'accepted'],
            'checks.privacy' => ['exclude_unless:decision,valider', 'required', 'accepted'],
        ]);

        $reviewedFiche = DB::transaction(function () use ($fiche, $request, $validated): Fiche {
            $lockedFiche = Fiche::query()->lockForUpdate()->findOrFail($fiche->id);
            abort_unless($lockedFiche->status === 'brouillon', 409, 'Cette fiche n’est plus en attente de revue.');

            $reviewedAt = now();
            $checklist = $validated['decision'] === 'valider' ? $validated['checks'] : null;

            $lockedFiche->revisions()->create([
                'reviewer_id' => $request->user()->id,
                'reviewer_name' => $request->user()->name,
                'decision' => $validated['decision'],
                'reason' => $validated['reason'],
                'content_snapshot' => $this->snapshot($lockedFiche),
                'checklist' => $checklist,
                'reviewed_at' => $reviewedAt,
            ]);

            if ($validated['decision'] === 'valider') {
                $lockedFiche->update([
                    'status' => 'publie',
                    'reviewed_at' => $reviewedAt,
                ]);
            }

            return $lockedFiche->refresh();
        });

        ActivityLog::record($validated['decision'] === 'valider' ? 'fiche.publier' : 'fiche.corrections', $reviewedFiche, $reviewedFiche->title, $validated['reason']);

        $message = $validated['decision'] === 'valider'
            ? 'La fiche a été publiée après revue et son historique a été enregistré.'
            : 'Le retour éditorial a été enregistré. La fiche reste en brouillon.';

        return redirect()
            ->route('committee.fiches.show', $reviewedFiche)
            ->with('status', $message);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateEditorialContent(Request $request, Fiche $fiche): array
    {
        $variantIds = $fiche->variants()->pluck('id')->all();

        $validator = Validator::make($request->all(), [
            'reason' => ['required', 'string', 'min:10', 'max:5000'],
            'privacy_confirmed' => ['accepted'],
            'title' => ['required', 'string', 'min:5', 'max:180'],
            'summary' => ['required', 'string', 'min:20', 'max:1200'],
            'principle' => ['required', 'string', 'min:30', 'max:8000'],
            'when_to_use' => ['required', 'string', 'max:3000'],
            'when_to_avoid' => ['required', 'string', 'max:3000'],
            'result_reading' => ['required', 'string', 'min:20', 'max:5000'],
            'report_sentence' => ['nullable', 'string', 'max:600'],
            'common_errors' => ['required', 'string', 'max:3000'],
            'level' => ['required', Rule::in(['debutant', 'intermediaire', 'avance'])],
            'program_part' => ['nullable', 'string', 'max:120'],
            'visualization' => ['nullable', 'string', 'max:40', 'regex:/^[a-z0-9-]+$/'],
            'variants' => ['required', 'array', 'min:1'],
            'variants.*.id' => ['required', 'integer', Rule::in($variantIds)],
            'variants.*.libraries' => ['required', 'string', 'max:1000'],
            'variants.*.target_versions' => ['nullable', 'string', 'max:1000'],
            'variants.*.tested_versions' => ['required', 'string', 'max:1000'],
            'variants.*.code' => ['required', 'string', 'min:5', 'max:30000'],
            'variants.*.sample_output' => ['nullable', 'string', 'max:10000'],
            'variants.*.explanations' => ['nullable', 'array'],
            'variants.*.explanations.*.id' => ['required', 'integer'],
            'variants.*.explanations.*.title' => ['required', 'string', 'min:3', 'max:180'],
            'variants.*.explanations.*.explanation' => ['required', 'string', 'min:10', 'max:5000'],
            'variants.*.explanations.*.line_start' => ['required', 'integer', 'min:1'],
            'variants.*.explanations.*.line_end' => ['required', 'integer', 'min:1'],
            'variants.*.parameters' => ['nullable', 'array'],
            'variants.*.parameters.*.id' => ['required', 'integer'],
            'variants.*.parameters.*.name' => ['required', 'string', 'max:255'],
            'variants.*.parameters.*.role' => ['required', 'string', 'max:500'],
            'variants.*.parameters.*.effect_if_increased' => ['required', 'string', 'max:2000'],
            'variants.*.parameters.*.starting_value' => ['nullable', 'string', 'max:255'],
        ], [
            'privacy_confirmed.accepted' => 'Confirmez que les modifications ne contiennent aucune donnée confidentielle.',
            'visualization.regex' => 'L’identifiant de l’illustration ne contient que des minuscules, chiffres et tirets.',
        ]);

        $validator->after(function ($validator) use ($request): void {
            foreach ((array) $request->input('variants', []) as $variantIndex => $variant) {
                $lineCount = substr_count($this->normalizeNewlines((string) ($variant['code'] ?? '')), "\n") + 1;

                foreach ((array) ($variant['explanations'] ?? []) as $explanationIndex => $explanation) {
                    $start = (int) ($explanation['line_start'] ?? 0);
                    $end = (int) ($explanation['line_end'] ?? 0);
                    $key = "variants.{$variantIndex}.explanations.{$explanationIndex}.line_end";

                    if ($end < $start) {
                        $validator->errors()->add($key, 'La dernière ligne doit suivre la première ligne du bloc.');
                    } elseif ($end > $lineCount) {
                        $validator->errors()->add($key, "Le bloc dépasse la fin du code ({$lineCount} lignes).");
                    }
                }
            }
        });

        return $validator->validate();
    }

    private function assertConfidentiality(Request $request, ConfidentialityScanner $scanner): void
    {
        $flatten = static function (mixed $value) use (&$flatten): array {
            if (is_string($value) || is_int($value) || is_float($value)) {
                return [(string) $value];
            }

            if (is_array($value)) {
                $flattened = [];
                foreach ($value as $item) {
                    $flattened = array_merge($flattened, $flatten($item));
                }

                return $flattened;
            }

            return [];
        };

        $findings = $scanner->findings(implode("\n", $flatten($request->except(['_token', '_method']))));

        if ($findings !== []) {
            $request->replace([]);
            $request->query->replace([]);

            throw ValidationException::withMessages([
                'confidentiality' => 'Les modifications contiennent des données à retirer : '.implode(', ', $findings).'. Aucune valeur détectée n’est affichée ni enregistrée.',
            ]);
        }
    }

    /**
     * Instantané complet de la fiche avant modification ou décision.
     *
     * @return array<string, mixed>
     */
    private function snapshot(Fiche $fiche): array
    {
        $fiche->loadMissing(['variants.explanations', 'variants.parameters', 'taxonomies']);

        return [
            'slug' => $fiche->slug,
            'title' => $fiche->title,
            'summary' => $fiche->summary,
            'principle' => $fiche->principle,
            'when_to_use' => $fiche->when_to_use,
            'when_to_avoid' => $fiche->when_to_avoid,
            'result_reading' => $fiche->result_reading,
            'report_sentence' => $fiche->report_sentence,
            'common_errors' => $fiche->common_errors,
            'level' => $fiche->level,
            'status' => $fiche->status,
            'program_part' => $fiche->program_part,
            'visualization' => $fiche->visualization,
            'taxonomies' => $fiche->taxonomies->pluck('slug')->all(),
            'variants' => $fiche->variants->map(fn (Variante $variant): array => [
                'id' => $variant->id,
                'slug' => $variant->slug,
                'language' => $variant->language,
                'libraries' => $variant->libraries,
                'target_versions' => $variant->target_versions,
                'tested_versions' => $variant->tested_versions,
                'code' => $variant->code,
                'sample_output' => $variant->sample_output,
                'explanations' => $variant->explanations->map(fn ($explanation): array => [
                    'title' => $explanation->title,
                    'explanation' => $explanation->explanation,
                    'line_start' => $explanation->line_start,
                    'line_end' => $explanation->line_end,
                ])->all(),
                'parameters' => $variant->parameters->map(fn ($parameter): array => [
                    'name' => $parameter->name,
                    'role' => $parameter->role,
                    'effect_if_increased' => $parameter->effect_if_increased,
                    'starting_value' => $parameter->starting_value,
                ])->all(),
            ])->all(),
        ];
    }

    /**
     * @return list<string>
     */
    private function lines(string $value): array
    {
        return array_values(array_filter(
            array_map('trim', explode("\n", $this->normalizeNewlines($value))),
            static fn (string $line): bool => $line !== '',
        ));
    }

    private function normalizeNewlines(string $value): string
    {
        return str_replace(["\r\n", "\r"], "\n", $value);
    }
}
