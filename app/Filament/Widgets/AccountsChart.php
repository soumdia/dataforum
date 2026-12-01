<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\AdminOnly;
use App\Models\User;
use Filament\Widgets\ChartWidget;

class AccountsChart extends ChartWidget
{
    use AdminOnly;

    protected static ?int $sort = 5;

    protected ?string $heading = 'Comptes';

    protected ?string $maxHeight = '260px';

    public ?string $filter = 'account_status';

    private const LABELS = [
        'account_status' => ['valide' => 'Validés', 'en_attente' => 'En attente', 'refuse' => 'Refusés', 'suspendu' => 'Suspendus'],
        'status' => ['etudiant' => 'Étudiants', 'professionnel' => 'Professionnels', 'enseignant' => 'Enseignants'],
    ];

    protected function getFilters(): ?array
    {
        return ['account_status' => 'Par état du compte', 'status' => 'Par profil', 'role' => 'Par rôle'];
    }

    protected function getData(): array
    {
        if ($this->filter === 'role') {
            $committee = User::query()->role('comite')->count();
            $admins = User::query()->role('admin')->count();
            $data = [
                'Administrateurs' => $admins,
                'Comité' => $committee,
                'Membres' => max(0, User::query()->where('account_status', 'valide')->count() - $committee - $admins),
            ];
        } else {
            $column = $this->filter === 'status' ? 'status' : 'account_status';
            $counts = User::query()->selectRaw("{$column} as value, count(*) as total")->groupBy($column)->pluck('total', 'value');
            $data = collect(self::LABELS[$column])->mapWithKeys(fn (string $label, string $key) => [$label => (int) ($counts[$key] ?? 0)])->all();
        }

        return [
            'datasets' => [[
                'label' => 'Comptes',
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
