<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\AdminOnly;
use App\Models\ActivityLog;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestActivityTable extends TableWidget
{
    use AdminOnly;

    protected static ?int $sort = 8;

    protected static ?string $heading = 'Dernières décisions';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => ActivityLog::query()->with('actor')->latest('created_at'))
            ->columns([
                TextColumn::make('created_at')->label('Date')->since()->tooltip(fn (ActivityLog $record) => $record->created_at?->format('d/m/Y H:i')),
                TextColumn::make('actor.name')->label('Par')->placeholder('Système'),
                TextColumn::make('action')->label('Action')
                    ->formatStateUsing(fn (string $state): string => ActivityLog::ACTIONS[$state] ?? $state)
                    ->badge(),
                TextColumn::make('subject_label')->label('Sur')->limit(40),
            ])
            ->paginated([5, 10])
            ->defaultPaginationPageOption(5)
            ->emptyStateHeading('Aucune décision pour le moment');
    }
}
