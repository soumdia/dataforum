<?php

namespace App\Services;

use App\Filament\Resources\FicheReportResource;
use App\Filament\Resources\UserResource;
use App\Models\FicheReport;
use App\Models\Soumission;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Collection;

/**
 * Notifications affichées dans la cloche du panneau d'administration.
 */
class AdminAlerts
{
    public function newRegistration(User $user): void
    {
        $this->send(
            Notification::make()
                ->title('Nouvelle demande d’inscription')
                ->body($user->name.' — '.($user->organization ?: 'organisation non précisée'))
                ->icon('heroicon-o-user-plus')
                ->warning()
                ->actions([
                    Action::make('ouvrir')
                        ->label('Examiner la demande')
                        ->url(UserResource::getUrl('index', ['filters' => ['account_status' => ['value' => 'en_attente']]], panel: 'admin'))
                        ->markAsRead(),
                ]),
        );
    }

    public function newSubmission(Soumission $soumission): void
    {
        $isVariant = $soumission->type === 'variante';
        $title = $soumission->title ?? $soumission->targetFiche?->title ?? 'Sans titre';

        $this->send(
            Notification::make()
                ->title($isVariant ? 'Nouvelle variante à analyser' : 'Nouvelle fiche proposée')
                ->body(($isVariant ? 'Sur la fiche : ' : '').$title.' — par '.($soumission->author?->name ?? 'un membre'))
                ->icon($isVariant ? 'heroicon-o-code-bracket' : 'heroicon-o-document-plus')
                ->info()
                ->actions([
                    Action::make('ouvrir')
                        ->label('Ouvrir la proposition')
                        ->url(route('committee.submissions.show', $soumission))
                        ->markAsRead(),
                ]),
        );
    }

    public function newReport(FicheReport $report): void
    {
        $this->send(
            Notification::make()
                ->title('Erreur signalée sur une fiche')
                ->body(($report->fiche?->title ?? 'Fiche').' — '.(FicheReport::KINDS[$report->kind] ?? $report->kind))
                ->icon('heroicon-o-flag')
                ->danger()
                ->actions([
                    Action::make('ouvrir')
                        ->label('Voir les signalements')
                        ->url(FicheReportResource::getUrl('index', panel: 'admin'))
                        ->markAsRead(),
                ]),
        );
    }

    private function send(Notification $notification): void
    {
        $admins = $this->admins();

        if ($admins->isNotEmpty()) {
            $notification->sendToDatabase($admins);
        }
    }

    private function admins(): Collection
    {
        return User::query()->role('admin')->where('account_status', 'valide')->get();
    }
}
