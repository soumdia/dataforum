<?php

namespace App\Http\Controllers;

use App\Models\Fiche;
use App\Models\Soumission;
use App\Models\User;
use App\Notifications\SubmissionReceived;
use App\Services\AdminAlerts;
use App\Services\ConfidentialityScanner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class ContributionController extends Controller
{
    public function create(Request $request): View
    {
        $type = $request->query('type', 'nouvelle');
        abort_unless(in_array($type, ['nouvelle', 'variante'], true), 404);

        $targetFiche = null;

        if ($type === 'variante') {
            abort_unless($request->filled('fiche'), 404);
            $targetFiche = Fiche::query()
                ->where('status', 'publie')
                ->findOrFail($request->integer('fiche'));
        }

        return view('contributions.create', [
            'type' => $type,
            'targetFiche' => $targetFiche,
            'soumission' => null,
        ]);
    }

    public function duplicates(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'min:3', 'max:180'],
        ]);

        try {
            $fiches = Fiche::search($validated['q'])
                ->take(5)
                ->get()
                ->map(fn (Fiche $fiche): array => [
                    'id' => $fiche->id,
                    'title' => $fiche->title,
                    'summary' => $fiche->summary,
                    'url' => route('fiches.show', $fiche),
                    'variant_url' => route('contributions.create', [
                        'type' => 'variante',
                        'fiche' => $fiche->id,
                    ]),
                ]);
        } catch (Throwable $exception) {
            Log::warning('La recherche de doublons de contributions est indisponible.', [
                'exception' => $exception::class,
            ]);

            return response()->json([
                'message' => 'La vérification des doublons est momentanément indisponible. Réessayez plus tard.',
            ], 503);
        }

        return response()->json(['fiches' => $fiches]);
    }

    public function store(Request $request, ConfidentialityScanner $scanner): RedirectResponse
    {
        $this->assertConfidentiality($request, $scanner);
        $payload = $this->validatedPayload($request);

        $soumission = Soumission::query()->create([
            'author_id' => $request->user()->id,
            'target_fiche_id' => $payload['target_fiche_id'] ?? null,
            'domain_taxonomy_id' => $this->resolveDomain($payload),
            'type' => $payload['type'],
            'title' => $payload['title'] ?? null,
            'content' => $this->makeContent($payload),
            'status' => Soumission::STATUS_PENDING,
            'privacy_confirmed_at' => now(),
            'submitted_at' => now(),
        ]);

        $this->notifyReviewers($soumission);

        return redirect()
            ->route('contributions.show', $soumission)
            ->with('status', 'Votre contribution a été transmise au comité pour relecture.');
    }

    public function index(Request $request): View
    {
        $soumissions = Soumission::query()
            ->with(['targetFiche', 'publishedFiche'])
            ->where('author_id', $request->user()->id)
            ->latest('submitted_at')
            ->paginate(15);

        return view('contributions.index', compact('soumissions'));
    }

    public function show(Request $request, Soumission $soumission): View
    {
        $this->authorizeOwner($request, $soumission);
        $soumission->load(['targetFiche', 'publishedFiche', 'comments.author']);

        return view('contributions.show', compact('soumission'));
    }

    public function edit(Request $request, Soumission $soumission): View
    {
        $this->authorizeOwner($request, $soumission);
        abort_unless($soumission->status === Soumission::STATUS_CORRECTIONS, 403);
        $soumission->load('targetFiche');

        return view('contributions.create', [
            'type' => $soumission->type,
            'targetFiche' => $soumission->targetFiche,
            'soumission' => $soumission,
        ]);
    }

    public function update(
        Request $request,
        Soumission $soumission,
        ConfidentialityScanner $scanner,
    ): RedirectResponse {
        $this->authorizeOwner($request, $soumission);
        abort_unless($soumission->status === Soumission::STATUS_CORRECTIONS, 403);

        $this->assertConfidentiality($request, $scanner);
        $payload = $this->validatedPayload($request, $soumission->type, $soumission->target_fiche_id);

        $soumission = DB::transaction(function () use ($request, $soumission, $payload): Soumission {
            $locked = Soumission::query()->lockForUpdate()->findOrFail($soumission->id);
            abort_unless($locked->author_id === $request->user()->id, 404);
            abort_unless($locked->status === Soumission::STATUS_CORRECTIONS, 403);

            $locked->update([
                'title' => $payload['title'] ?? null,
                'domain_taxonomy_id' => $this->resolveDomain($payload),
                'content' => $this->makeContent($payload),
                'status' => Soumission::STATUS_PENDING,
                'reviewed_by' => null,
                'reviewed_at' => null,
                'submitted_at' => now(),
            ]);

            return $locked->fresh();
        });

        $this->notifyReviewers($soumission);

        return redirect()
            ->route('contributions.show', $soumission)
            ->with('status', 'Votre contribution corrigée a été renvoyée au comité.');
    }

    /**
     * Domaine choisi pour une nouvelle fiche, ou domaine de la fiche ciblée par une variante.
     */
    private function resolveDomain(array $payload): ?int
    {
        if (($payload['type'] ?? null) === 'variante') {
            return Fiche::query()->find($payload['target_fiche_id'] ?? 0)
                ?->taxonomies()
                ->where('type', 'domaine')
                ->value('taxonomies.id');
        }

        return isset($payload['domain_taxonomy_id']) ? (int) $payload['domain_taxonomy_id'] : null;
    }

    private function validatedPayload(Request $request, ?string $expectedType = null, ?int $expectedTarget = null): array
    {
        $type = $expectedType ?? $request->input('type');
        $rules = [
            'type' => ['required', Rule::in(['nouvelle', 'variante'])],
            'target_fiche_id' => [
                Rule::requiredIf($type === 'variante'),
                'nullable',
                'integer',
                Rule::exists('fiches', 'id')->where(fn ($query) => $query->where('status', 'publie')),
                Rule::prohibitedIf($type === 'nouvelle'),
            ],
            'title' => [Rule::requiredIf($type === 'nouvelle'), Rule::prohibitedIf($type === 'variante'), 'nullable', 'string', 'min:5', 'max:180'],
            'summary' => [Rule::requiredIf($type === 'nouvelle'), Rule::prohibitedIf($type === 'variante'), 'nullable', 'string', 'min:20', 'max:1200'],
            'principle' => [Rule::requiredIf($type === 'nouvelle'), Rule::prohibitedIf($type === 'variante'), 'nullable', 'string', 'min:30', 'max:8000'],
            'when_to_use' => [Rule::requiredIf($type === 'nouvelle'), Rule::prohibitedIf($type === 'variante'), 'nullable', 'string', 'max:3000'],
            'when_to_avoid' => [Rule::requiredIf($type === 'nouvelle'), Rule::prohibitedIf($type === 'variante'), 'nullable', 'string', 'max:3000'],
            'result_reading' => [Rule::requiredIf($type === 'nouvelle'), Rule::prohibitedIf($type === 'variante'), 'nullable', 'string', 'min:20', 'max:5000'],
            'report_sentence' => [Rule::prohibitedIf($type === 'variante'), 'nullable', 'string', 'max:600'],
            'common_errors' => [Rule::requiredIf($type === 'nouvelle'), Rule::prohibitedIf($type === 'variante'), 'nullable', 'string', 'max:3000'],
            'domain_taxonomy_id' => ['nullable', 'integer', Rule::prohibitedIf($type === 'variante'), Rule::exists('taxonomies', 'id')->where(fn ($query) => $query->where('type', 'domaine'))],
            'level' => [Rule::requiredIf($type === 'nouvelle'), Rule::prohibitedIf($type === 'variante'), 'nullable', Rule::in(['debutant', 'intermediaire', 'avance'])],
            'language' => ['required', Rule::in(['Python', 'R'])],
            'libraries' => ['required', 'string', 'max:1000'],
            'code' => ['required', 'string', 'min:5', 'max:30000'],
            'sample_output' => ['nullable', 'string', 'max:10000'],
            'explanation' => ['required', 'string', 'min:20', 'max:5000'],
            'parameters' => ['nullable', 'string', 'max:8000'],
            'privacy_confirmed' => ['accepted'],
        ];

        $payload = $request->validate($rules);

        if ($expectedType !== null && $payload['type'] !== $expectedType) {
            abort(422, 'Le type de contribution ne peut pas être modifié pendant une correction.');
        }

        if ($expectedTarget !== null && (int) ($payload['target_fiche_id'] ?? 0) !== $expectedTarget) {
            abort(422, 'La fiche ciblée ne peut pas être modifiée pendant une correction.');
        }

        $payload['type'] = $type;

        return $payload;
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
        $findings = $scanner->findings(implode("\n", $flatten($request->all())));

        if ($findings !== []) {
            $request->replace([]);
            $request->json()->replace([]);
            $request->query->replace([]);

            throw ValidationException::withMessages([
                'confidentiality' => 'La contribution contient des données à retirer : '.implode(', ', $findings).'. Aucune valeur détectée n’est affichée ni enregistrée.',
            ]);
        }
    }

    private function makeContent(array $payload): array
    {
        $libraries = array_values(array_filter(array_map('trim', explode(',', $payload['libraries']))));

        if ($libraries === []) {
            throw ValidationException::withMessages([
                'libraries' => 'Indiquez au moins une bibliothèque ou précisez « bibliothèque standard ».',
            ]);
        }

        $content = [
            'language' => $payload['language'],
            'libraries' => $libraries,
            'code' => $payload['code'],
            'sample_output' => $payload['sample_output'] ?? null,
            'explanation' => $payload['explanation'],
            'parameters' => $this->parseParameters($payload['parameters'] ?? ''),
        ];

        if ($payload['type'] === 'nouvelle') {
            $content += [
                'summary' => $payload['summary'],
                'principle' => $payload['principle'],
                'when_to_use' => $this->parseLines($payload['when_to_use']),
                'when_to_avoid' => $this->parseLines($payload['when_to_avoid']),
                'result_reading' => $payload['result_reading'],
                'report_sentence' => $payload['report_sentence'] ?? null,
                'common_errors' => $this->parseLines($payload['common_errors']),
                'level' => $payload['level'],
            ];
        }

        return $content;
    }

    private function parseLines(string $text): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\R/', $text) ?: []),
            static fn (string $line): bool => $line !== '',
        ));
    }

    private function parseParameters(string $text): array
    {
        $parameters = [];
        $names = [];

        foreach ($this->parseLines($text) as $position => $line) {
            if ($position >= 25) {
                throw ValidationException::withMessages([
                    'parameters' => 'Vous pouvez décrire au maximum 25 paramètres.',
                ]);
            }

            $parts = array_map('trim', explode('|', $line));

            if (count($parts) < 3 || count($parts) > 4 || $parts[0] === '' || $parts[1] === '' || $parts[2] === '') {
                throw ValidationException::withMessages([
                    'parameters' => 'Chaque paramètre doit respecter le format : nom | rôle | effet si augmenté | valeur initiale (facultative).',
                ]);
            }

            if (mb_strlen($parts[0]) > 255 || mb_strlen($parts[1]) > 500 || mb_strlen($parts[2]) > 2000 || mb_strlen($parts[3] ?? '') > 255) {
                throw ValidationException::withMessages([
                    'parameters' => 'Un ou plusieurs paramètres dépassent la longueur autorisée.',
                ]);
            }

            $normalizedName = mb_strtolower($parts[0]);
            if (in_array($normalizedName, $names, true)) {
                throw ValidationException::withMessages([
                    'parameters' => 'Chaque paramètre doit avoir un nom unique.',
                ]);
            }
            $names[] = $normalizedName;

            $parameters[] = [
                'name' => $parts[0],
                'role' => $parts[1],
                'effect_if_increased' => $parts[2],
                'starting_value' => $parts[3] ?? null,
                'position' => $position,
            ];
        }

        return $parameters;
    }

    private function notifyReviewers(Soumission $soumission): void
    {
        $reviewers = User::query()
            ->role(['admin', 'comite'])
            ->where('account_status', 'valide')
            ->whereNotNull('email_verified_at')
            ->get();

        Notification::send($reviewers, new SubmissionReceived($soumission));
        app(AdminAlerts::class)->newSubmission($soumission);
    }

    private function authorizeOwner(Request $request, Soumission $soumission): void
    {
        abort_unless($soumission->author_id === $request->user()->id, 404);
    }
}
