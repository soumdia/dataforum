<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FicheResource\Pages\ListFiches;
use App\Models\ActivityLog;
use App\Models\Fiche;
use Filament\Actions\Action;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * Vue d’administration des fiches : suivi du corpus et fiches mises en avant.
 * La publication reste réservée au circuit de revue du comité.
 */
class FicheResource extends Resource
{
    public const MAX_FEATURED = 6;

    protected static ?string $model = Fiche::class;

    protected static ?string $navigationLabel = 'Fiches et mise en avant';

    protected static ?string $modelLabel = 'fiche';

    protected static ?string $pluralModelLabel = 'fiches';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('title')
            ->columns([
                TextColumn::make('title')->label('Titre')->searchable()->sortable()->wrap(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'publie' ? 'Publiée' : 'Brouillon')
                    ->color(fn (string $state): string => $state === 'publie' ? 'success' : 'warning'),
                TextColumn::make('level_label')->label('Niveau'),
                TextColumn::make('program_part')->label('Partie du programme')->toggleable()->wrap(),
                IconColumn::make('featured_at')
                    ->label('À la une')
                    ->boolean()
                    ->getStateUsing(fn (Fiche $record): bool => $record->featured_at !== null),
                TextColumn::make('reviewed_at')->label('Vérifiée le')->date('d/m/Y')->sortable()->placeholder('Non vérifiée'),
            ])
            ->filters([
                SelectFilter::make('status')->label('Statut')->options(['brouillon' => 'Brouillon', 'publie' => 'Publiée']),
                SelectFilter::make('program_part')
                    ->label('Partie du programme')
                    ->options(fn (): array => Fiche::query()->whereNotNull('program_part')->distinct()->orderBy('program_part')->pluck('program_part', 'program_part')->all()),
                TernaryFilter::make('featured')
                    ->label('À la une')
                    ->queries(
                        true: fn (Builder $query) => $query->whereNotNull('featured_at'),
                        false: fn (Builder $query) => $query->whereNull('featured_at'),
                    ),
            ])
            ->recordActions([
                Action::make('feature')
                    ->label('Mettre à la une')
                    ->icon('heroicon-o-star')
                    ->visible(fn (Fiche $record): bool => $record->status === 'publie' && $record->featured_at === null)
                    ->disabled(fn (): bool => Fiche::query()->whereNotNull('featured_at')->count() >= self::MAX_FEATURED)
                    ->tooltip(fn (): ?string => Fiche::query()->whereNotNull('featured_at')->count() >= self::MAX_FEATURED
                        ? 'Six fiches sont déjà à la une : retirez-en une d’abord.'
                        : null)
                    ->action(function (Fiche $record): void {
                        $record->update(['featured_at' => now()]);
                        ActivityLog::record('fiche.mise_en_avant', $record, $record->title);
                    }),
                Action::make('unfeature')
                    ->label('Retirer de la une')
                    ->icon('heroicon-o-x-mark')
                    ->color('gray')
                    ->visible(fn (Fiche $record): bool => $record->featured_at !== null)
                    ->action(function (Fiche $record): void {
                        $record->update(['featured_at' => null]);
                        ActivityLog::record('fiche.retrait_mise_en_avant', $record, $record->title);
                    }),
                Action::make('open')
                    ->label('Ouvrir la revue')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (Fiche $record): string => route('committee.fiches.show', $record)),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFiches::route('/'),
        ];
    }
}
