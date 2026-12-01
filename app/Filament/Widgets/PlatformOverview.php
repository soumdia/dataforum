<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\FicheResource;
use App\Filament\Resources\TaxonomyResource;
use App\Filament\Resources\UserResource;
use App\Filament\Widgets\Concerns\AdminOnly;
use App\Models\Fiche;
use App\Models\ReadingHistory;
use App\Models\Soumission;
use App\Models\Taxonomy;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class PlatformOverview extends StatsOverviewWidget
{
    use AdminOnly;

    protected static ?int $sort = 2;

    protected ?string $heading = 'Utilisation du site';

    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $accounts = User::query()->count();
        $validated = User::query()->where('account_status', 'valide')->count();
        $committee = User::query()->role('comite')->count();
        $publishedFiches = Fiche::query()->published()->count();
        $categories = Taxonomy::query()->count();
        $contributions = Soumission::query()->where('status', Soumission::STATUS_PUBLISHED)->count();
        $views = (int) ReadingHistory::query()->sum('views');
        $activeReaders = ReadingHistory::query()->where('last_read_at', '>=', now()->subDays(30))->distinct()->count('user_id');
        $favorites = DB::table('favorite_fiches')->count();

        $weeklyAccounts = collect(range(7, 0))
            ->map(fn (int $weeksAgo): int => User::query()
                ->whereBetween('created_at', [now()->subWeeks($weeksAgo + 1), now()->subWeeks($weeksAgo)])
                ->count())
            ->all();

        return [
            Stat::make('Comptes', $accounts)
                ->description($validated.' validés')
                ->descriptionIcon('heroicon-m-users')
                ->chart($weeklyAccounts)
                ->color('primary')
                ->url(UserResource::getUrl('index')),
            Stat::make('Membres du comité', $committee)
                ->description('Gérer les droits du comité')
                ->descriptionIcon('heroicon-m-shield-check')
                ->color('primary')
                ->url(UserResource::getUrl('index', ['filters' => ['roles' => ['value' => 'comite']]])),
            Stat::make('Fiches publiées', $publishedFiches)
                ->description($contributions.' contribution(s) de membres publiée(s)')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary')
                ->url(FicheResource::getUrl('index')),
            Stat::make('Catégories', $categories)
                ->description('Objectifs, étapes, outils, domaines')
                ->descriptionIcon('heroicon-m-tag')
                ->color('primary')
                ->url(TaxonomyResource::getUrl('index')),
            Stat::make('Consultations de fiches', $views)
                ->description($activeReaders.' lecteur(s) actif(s) sur 30 jours')
                ->descriptionIcon('heroicon-m-eye')
                ->color('primary'),
            Stat::make('Fiches en favoris', $favorites)
                ->description('Total des ajouts aux favoris')
                ->descriptionIcon('heroicon-m-star')
                ->color('primary'),
        ];
    }
}
