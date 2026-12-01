<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\FicheReportResource;
use App\Filament\Resources\UserResource;
use App\Filament\Widgets\Concerns\AdminOnly;
use App\Models\FicheReport;
use App\Models\Soumission;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PendingTasksOverview extends StatsOverviewWidget
{
    use AdminOnly;

    protected static ?int $sort = 1;

    protected ?string $heading = 'À traiter';

    protected ?string $description = 'Demandes qui attendent une décision.';

    protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $pendingAccounts = User::query()->where('account_status', 'en_attente')->count();
        $pendingSubmissions = Soumission::query()->where('status', Soumission::STATUS_PENDING);
        $variants = (clone $pendingSubmissions)->where('type', 'variante')->count();
        $newFiches = (clone $pendingSubmissions)->where('type', 'nouvelle')->count();
        $openReports = FicheReport::query()->where('status', 'ouvert')->count();

        return [
            Stat::make('Inscriptions à valider', $pendingAccounts)
                ->description($pendingAccounts > 0 ? 'Ouvrir la liste des comptes en attente' : 'Aucune demande en attente')
                ->descriptionIcon('heroicon-m-user-plus')
                ->color($pendingAccounts > 0 ? 'warning' : 'success')
                ->url(UserResource::getUrl('index', ['filters' => ['account_status' => ['value' => 'en_attente']]])),
            Stat::make('Variantes à analyser', $variants)
                ->description('Propositions de code sur des fiches existantes')
                ->descriptionIcon('heroicon-m-code-bracket')
                ->color($variants > 0 ? 'warning' : 'success')
                ->url(route('committee.submissions.index')),
            Stat::make('Nouvelles fiches proposées', $newFiches)
                ->description('En attente de relecture par le comité')
                ->descriptionIcon('heroicon-m-document-plus')
                ->color($newFiches > 0 ? 'warning' : 'success')
                ->url(route('committee.submissions.index')),
            Stat::make('Signalements d’erreur ouverts', $openReports)
                ->description($openReports > 0 ? 'Erreurs signalées par les membres' : 'Aucun signalement ouvert')
                ->descriptionIcon('heroicon-m-flag')
                ->color($openReports > 0 ? 'danger' : 'success')
                ->url(FicheReportResource::getUrl('index')),
        ];
    }
}
