<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\AdminOnly;
use App\Models\FicheReport;
use App\Models\Soumission;
use App\Models\User;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class ActivityTrendChart extends ChartWidget
{
    use AdminOnly;

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Activité par semaine';

    protected ?string $description = 'Inscriptions, propositions de contenu et signalements.';

    protected ?string $maxHeight = '300px';

    public ?string $filter = '12';

    protected function getFilters(): ?array
    {
        return ['4' => '4 dernières semaines', '12' => '12 dernières semaines', '26' => '6 derniers mois'];
    }

    protected function getData(): array
    {
        $weeks = (int) ($this->filter ?? 12);
        $starts = collect(range($weeks - 1, 0))->map(fn (int $ago): Carbon => now()->startOfWeek()->subWeeks($ago));

        $count = fn (string $model, string $column): array => $starts
            ->map(fn (Carbon $start): int => $model::query()
                ->whereBetween($column, [$start, $start->copy()->endOfWeek()])
                ->count())
            ->all();

        return [
            'datasets' => [
                $this->line('Inscriptions', $count(User::class, 'created_at'), Palette::SERIES[0]),
                $this->line('Propositions', $count(Soumission::class, 'submitted_at'), Palette::SERIES[1]),
                $this->line('Signalements', $count(FicheReport::class, 'created_at'), Palette::SERIES[2]),
            ],
            'labels' => $starts->map(fn (Carbon $start): string => $start->format('d/m'))->all(),
        ];
    }

    private function line(string $label, array $data, string $color): array
    {
        return [
            'label' => $label,
            'data' => $data,
            'borderColor' => $color,
            'backgroundColor' => $color,
            'pointRadius' => 3,
            'tension' => 0,
            'fill' => false,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return ['scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]]];
    }
}
