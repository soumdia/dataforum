<?php

namespace App\Filament\Widgets;

/**
 * Couleurs pleines (aucun dégradé) reprises de la charte Data Forum.
 */
final class Palette
{
    public const ACCENT = '#0891b2';

    public const SERIES = ['#0891b2', '#047857', '#c2410c', '#6366f1', '#be123c', '#64748b', '#a16207', '#0f766e'];

    public static function take(int $count): array
    {
        return array_map(fn (int $index): string => self::SERIES[$index % count(self::SERIES)], range(0, max(0, $count - 1)));
    }
}
