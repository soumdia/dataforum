<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\AdminOnly;
use App\Models\FicheReport;
use App\Models\Soumission;
use Filament\Widgets\ChartWidget;

class ContributionsChart extends ChartWidget
{
    use AdminOnly;

    protected static ?int $sort = 6;

    protected ?string $heading = 'Contributions et signalements';

    protected ?string $maxHeight = '260px';

    public ?string $filter = 'soumissions';

    protected function getFilters(): ?array
    {
        return ['soumissions' => 'Propositions par état', 'types' => 'Propositions par type', 'signalements' => 'Signalements par état'];
    }

    protected function getData(): array
    {
        $data = match ($this->filter) {
            'types' => [
                'Variantes' => Soumission::query()->where('type', 'variante')->count(),
                'Nouvelles fiches' => Soumission::query()->where('type', 'nouvelle')->count(),
            ],
            'signalements' => collect(FicheReport::STATUSES)
                ->mapWithKeys(fn (string $label, string $status) => [$label => FicheReport::query()->where('status', $status)->count()])
                ->all(),
            default => [
                'En attente' => Soumission::query()->where('status', Soumission::STATUS_PENDING)->count(),
                'Corrections demandées' => Soumission::query()->where('status', Soumission::STATUS_CORRECTIONS)->count(),
                'Publiées' => Soumission::query()->where('status', Soumission::STATUS_PUBLISHED)->count(),
                'Refusées' => Soumission::query()->where('status', Soumission::STATUS_REJECTED)->count(),
            ],
        };

        return [
            'datasets' => [[
                'label' => 'Nombre',
                'data' => array_values($data),
                'backgroundColor' => Palette::take(count($data)),
                'borderWidth' => 0,
            ]],
            'labels' => array_keys($data),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return ['scales' => ['x' => ['display' => false], 'y' => ['display' => false]]];
    }
}
