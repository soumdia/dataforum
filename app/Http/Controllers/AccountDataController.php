<?php

namespace App\Http\Controllers;

use App\Models\FicheReport;
use App\Models\FicheRevision;
use App\Models\Soumission;
use App\Models\SoumissionCommentaire;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AccountDataController extends Controller
{
    public function show(): View
    {
        return view('account.data');
    }

    public function export(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->load([
            'favoriteFiches' => fn ($query) => $query->where('status', 'publie')->select('fiches.id', 'slug', 'title'),
            'readingHistories.fiche:id,slug,title',
            'parcoursProgressions.parcours:id,slug,title',
            'parcoursProgressions.completedSteps:id,title',
        ]);

        $data = [
            'exported_at' => now()->toIso8601String(),
            'profile' => [
                'name' => $user->name,
                'email' => $user->email,
                'email_verified_at' => $user->email_verified_at?->toIso8601String(),
                'status' => $user->status,
                'organization' => $user->organization,
                'motivation' => $user->motivation,
                'account_status' => $user->account_status,
                'rejection_reason' => $user->rejection_reason,
                'created_at' => $user->created_at?->toIso8601String(),
                'roles' => $user->getRoleNames()->all(),
            ],
            'preferences' => [
                'theme' => $user->theme,
                'preferred_language' => $user->preferred_language,
                'explanation_level' => $user->explanation_level,
            ],
            'favorites' => $user->favoriteFiches
                ->map(fn ($fiche): array => ['slug' => $fiche->slug, 'title' => $fiche->title])
                ->values(),
            'reading_history' => $user->readingHistories
                ->map(fn ($entry): array => [
                    'fiche' => $entry->fiche ? ['slug' => $entry->fiche->slug, 'title' => $entry->fiche->title] : null,
                    'views' => $entry->views,
                    'last_read_at' => $entry->last_read_at?->toIso8601String(),
                ])
                ->values(),
            'path_progress' => $user->parcoursProgressions
                ->map(fn ($progression): array => [
                    'path' => $progression->parcours
                        ? ['slug' => $progression->parcours->slug, 'title' => $progression->parcours->title]
                        : null,
                    'answers' => $progression->answers,
                    'completed_at' => $progression->completed_at?->toIso8601String(),
                    'completed_steps' => $progression->completedSteps
                        ->map(fn ($step): array => [
                            'title' => $step->title,
                            'completed_at' => $step->pivot->completed_at,
                        ])
                        ->values(),
                ])
                ->values(),
            'contributions' => Soumission::query()
                ->where('author_id', $user->id)
                ->with('comments')
                ->orderBy('id')
                ->get()
                ->map(fn (Soumission $submission): array => [
                    'type' => $submission->type,
                    'title' => $submission->title,
                    'content' => $submission->content,
                    'status' => $submission->status,
                    'submitted_at' => $submission->submitted_at?->toIso8601String(),
                    'reviewed_at' => $submission->reviewed_at?->toIso8601String(),
                    'comments' => $submission->comments
                        ->map(fn (SoumissionCommentaire $comment): array => [
                            'decision' => $comment->decision,
                            'body' => $comment->body,
                            'created_at' => $comment->created_at?->toIso8601String(),
                        ])
                        ->values(),
                ])
                ->values(),
            'review_comments' => SoumissionCommentaire::query()
                ->where('user_id', $user->id)
                ->with('soumission:id,title')
                ->orderBy('id')
                ->get()
                ->map(fn (SoumissionCommentaire $comment): array => [
                    'submission_title' => $comment->soumission?->title,
                    'decision' => $comment->decision,
                    'body' => $comment->body,
                    'created_at' => $comment->created_at?->toIso8601String(),
                ])
                ->values(),
            'fiche_reviews' => FicheRevision::query()
                ->where('reviewer_id', $user->id)
                ->with('fiche:id,slug,title')
                ->orderBy('id')
                ->get()
                ->map(fn (FicheRevision $revision): array => [
                    'fiche' => $revision->fiche
                        ? ['slug' => $revision->fiche->slug, 'title' => $revision->fiche->title]
                        : null,
                    'decision' => $revision->decision,
                    'reason' => $revision->reason,
                    'reviewed_at' => $revision->reviewed_at?->toIso8601String(),
                ])
                ->values(),
            'fiche_reports' => FicheReport::query()
                ->where('user_id', $user->id)
                ->with('fiche:id,slug,title')
                ->orderBy('created_at')
                ->get()
                ->map(fn (FicheReport $report): array => [
                    'fiche' => $report->fiche ? ['slug' => $report->fiche->slug, 'title' => $report->fiche->title] : null,
                    'kind' => $report->kind,
                    'section' => $report->section,
                    'message' => $report->message,
                    'status' => $report->status,
                    'created_at' => $report->created_at?->toIso8601String(),
                ])
                ->values(),
            'notifications' => DB::table('notifications')
                ->where('notifiable_type', $user->getMorphClass())
                ->where('notifiable_id', $user->id)
                ->orderBy('created_at')
                ->get(['type', 'data', 'read_at', 'created_at'])
                ->map(fn (object $notification): array => [
                    'type' => $notification->type,
                    'data' => json_decode($notification->data, true, flags: JSON_THROW_ON_ERROR),
                    'read_at' => $notification->read_at,
                    'created_at' => $notification->created_at,
                ])
                ->values(),
        ];

        return response()->json($data, 200, [
            'Cache-Control' => 'no-store, private',
            'Content-Disposition' => 'attachment; filename="dataforum-export-'.now()->format('Ymd').'.json"',
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
            'confirm_deletion' => ['accepted'],
        ], [
            'password.current_password' => 'Le mot de passe saisi ne correspond pas à votre compte.',
            'confirm_deletion.accepted' => 'Confirmez la suppression pour continuer.',
        ]);

        $user = $request->user();

        DB::transaction(function () use ($user): void {
            if ($user->hasRole('admin')) {
                $otherAdministratorExists = User::query()
                    ->role('admin')
                    ->where('id', '!=', $user->id)
                    ->lockForUpdate()
                    ->exists();

                if (! $otherAdministratorExists) {
                    throw ValidationException::withMessages([
                        'confirm_deletion' => 'Le dernier compte administrateur ne peut pas être supprimé.',
                    ]);
                }
            }

            FicheRevision::query()
                ->where('reviewer_id', $user->id)
                ->update([
                    'reviewer_id' => null,
                    'reviewer_name' => 'Compte supprimé',
                ]);

            SoumissionCommentaire::query()->where('user_id', $user->id)->delete();

            DB::table('notifications')
                ->where('notifiable_type', $user->getMorphClass())
                ->where('notifiable_id', $user->id)
                ->delete();
            DB::table('sessions')->where('user_id', $user->id)->delete();
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            DB::table('model_has_roles')
                ->where('model_type', $user->getMorphClass())
                ->where('model_id', $user->id)
                ->delete();
            DB::table('model_has_permissions')
                ->where('model_type', $user->getMorphClass())
                ->where('model_id', $user->id)
                ->delete();

            Auth::logout();
            $user->delete();
        });

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'Votre compte et vos données privées ont été supprimés. Les fiches publiées sont conservées sans attribution à votre compte.');
    }
}
