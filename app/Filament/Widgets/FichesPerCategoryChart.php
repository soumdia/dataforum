<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\AdminOnly;
use App\Models\Taxonomy;
use Filament\Widgets\ChartWidget;

class FichesPerCategoryChart extends ChartWidget
{
    use AdminOnly;

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Fiches publiées par catégorie';

    protected ?string $maxHeight = '420px';

    public ?string $filter = 'objectif';

    protected function getFilters(): ?array
    {
        return [
            'objectif' => 'Par objectif',
            'etape' => 'Par étape du projet',
            'outil' => 'Par outil / bibliothèque',
            'domaine' => 'Par domaine',
        ];
    }

    protected function getData(): array
    {
        $taxonomies = Taxonomy::query()
            ->where('type', $this->filter ?? 'objectif')
            ->withCount(['fiches' => fn ($query) => $query->published()])
            ->orderByDesc('fiches_count')
            ->orderBy('name')
            ->get();

        return [
            'datasets' => [[
                'label' => 'Fiches publiées',
                'data' => $taxonomies->pluck('fiches_count')->all(),
                'backgroundColor' => Palette::ACCENT,
                'borderColor' => Palette::ACCENT,
                'borderRadius' => 4,
            ]],
            'labels' => $taxonomies->pluck('name')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins' => ['legend' => ['display' => false]],
            'scales' => ['x' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]],
        ];
    }
}
