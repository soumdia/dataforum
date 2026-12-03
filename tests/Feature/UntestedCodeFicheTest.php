<?php

namespace Tests\Feature;

use App\Models\Fiche;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UntestedCodeFicheTest extends TestCase
{
    use RefreshDatabase;

    public function test_untested_sql_fiche_is_clearly_labelled_and_never_shows_an_output(): void
    {
        $fiche = Fiche::query()->where('slug', 'anova')->firstOrFail();
        $fiche->update(['code_executed' => false]);
        $variant = $fiche->variants()->create([
            'slug' => 'sql-postgresql',
            'language' => 'sql',
            'libraries' => ['PostgreSQL'],
            'code' => "SELECT groupe, AVG(poids) AS poids_moyen\nFROM plantes\nGROUP BY groupe;",
            'sample_output' => null,
            'executed' => false,
            'position' => 5,
        ]);
        $variant->explanations()->create(['title' => 'Moyenne par groupe', 'explanation' => 'GROUP BY calcule une moyenne par groupe.', 'line_start' => 1, 'line_end' => 3, 'position' => 0]);

        $this->actingAs(User::factory()->create())
            ->get(route('fiches.show', ['fiche' => $fiche, 'variante' => 'sql-postgresql']))
            ->assertOk()
            ->assertSee('Code non exécuté : à tester')
            ->assertSee('Code non exécuté par Data Forum.')
            ->assertSee('data-language="sql"', false)
            ->assertSee('>SQL</a>', false)
            ->assertDontSee('Sortie observée')
            ->assertDontSee('Vérifiée le');

        $this->get(route('fiches.index'))->assertOk()->assertSee('Code à tester');
    }
}
