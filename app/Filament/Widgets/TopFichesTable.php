<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\AdminOnly;
use App\Models\Fiche;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class TopFichesTable extends TableWidget
{
    use AdminOnly;

    protected static ?int $sort = 7;

    protected static ?string $heading = 'Fiches les plus consultées';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => Fiche::query()
                ->published()
                ->withSum('readingHistories as views_total', 'views')
                ->withCount('favoritedBy as favorites_total')
                ->orderByDesc('views_total')
                ->orderBy('title'))
            ->columns([
                TextColumn::make('title')->label('Fiche')->limit(60)
                    ->url(fn (Fiche $record): string => route('fiches.show', $record), shouldOpenInNewTab: true),
                TextColumn::make('views_total')->label('Consultations')->numeric()->default(0),
                TextColumn::make('favorites_total')->label('Favoris')->numeric(),
            ])
            ->paginated([5, 10])
            ->defaultPaginationPageOption(5);
    }
}
