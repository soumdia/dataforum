<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ActivityLogResource\Pages\ListActivityLogs;
use App\Models\ActivityLog;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

/**
 * Journal d’activité en lecture seule : validations de comptes et d’articles.
 */
class ActivityLogResource extends Resource
{
    protected static ?string $model = ActivityLog::class;

    protected static ?string $navigationLabel = 'Journal d’activité';

    protected static ?string $modelLabel = 'événement';

    protected static ?string $pluralModelLabel = 'journal d’activité';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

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
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Date')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('action')
                    ->label('Action')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ActivityLog::ACTIONS[$state] ?? $state),
                TextColumn::make('subject_label')->label('Concerne')->searchable()->wrap(),
                TextColumn::make('actor_name')->label('Par')->searchable()->placeholder('Système'),
                TextColumn::make('description')->label('Motif ou détail')->limit(80)->wrap()->placeholder('Aucun'),
            ])
            ->filters([
                SelectFilter::make('action')->label('Action')->options(ActivityLog::ACTIONS),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListActivityLogs::route('/'),
        ];
    }
}
