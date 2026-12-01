<?php

namespace Tests;

use App\Models\Fiche;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected $seed = true;

    /**
     * Le contenu de référence est publié à l'installation : ces aides remettent
     * des fiches en brouillon pour tester le circuit de revue éditoriale.
     */
    protected function markAsDraft(string ...$slugs): void
    {
        Fiche::query()->whereIn('slug', $slugs)->update(['status' => 'brouillon', 'reviewed_at' => null]);
    }

    protected function markAllAsDraft(): void
    {
        Fiche::query()->update(['status' => 'brouillon', 'reviewed_at' => null]);
    }
}
