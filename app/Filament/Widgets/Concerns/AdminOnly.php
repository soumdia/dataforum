<?php

namespace App\Filament\Widgets\Concerns;

trait AdminOnly
{
    public static function canView(): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }

    /**
     * Affichage immédiat : les requêtes sont légères et le chargement différé
     * ralentissait l'ouverture du tableau de bord.
     */
    public static function isLazyLoaded(): bool
    {
        return false;
    }
}
