<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FicheReportResource\Pages\ListFicheReports;
use App\Models\FicheReport;
use Filament\Actions\Action;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

/**
 * Vue d’ensemble des signalements ; leur traitement se fait dans l’espace du comité.
 */
class FicheReportResource extends Resource
{
    protected static ?string $model = FicheReport::class;

    protected static ?string $navigationLabel = 'Signalements';

    protected static ?string $modelLabel = 'signalement';

    protected static ?string $pluralModelLabel = 'signalements';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-flag';

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $open = FicheReport::query()->open()->count();

        return $open > 0 ? (string) $open : null;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Reçu le')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('fiche.title')->label('Fiche')->searchable()->wrap(),
                TextColumn::make('kind')->label('Type')->formatStateUsing(fn (string $state): string => FicheReport::KINDS[$state] ?? $state),
                TextColumn::make('message')->label('Message')->limit(80)->wrap(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => FicheReport::STATUSES[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'ouvert' => 'warning',
                        'traite' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('handler.name')->label('Traité par')->placeholder('Personne'),
            ])
            ->filters([
                SelectFilter::make('status')->label('Statut')->options(FicheReport::STATUSES),
            ])
            ->recordActions([
                Action::make('handle')
                    ->label('Traiter')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (): string => route('committee.reports.index')),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFicheReports::route('/'),
        ];
    }
}
