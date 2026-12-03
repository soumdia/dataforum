<?php

namespace Tests\Feature;

use App\Models\Fiche;
use App\Models\GlossaryTerm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GlossaryTest extends TestCase
{
    use RefreshDatabase;

    public function test_glossary_is_available_to_approved_members_and_keeps_draft_fiches_hidden(): void
    {
        $this->markAllAsDraft();
        $term = GlossaryTerm::query()->where('slug', 'foret-aleatoire')->firstOrFail();
        $member = User::factory()->create();

        $this->get(route('glossary.index'))
            ->assertRedirect(route('login'));

        $this->actingAs($member)
            ->get(route('glossary.index'))
            ->assertOk()
            ->assertSee('Glossaire')
            ->assertSee('F1-score');

        $this->get(route('glossary.show', $term))
            ->assertOk()
            ->assertSee('Forêt aléatoire')
            ->assertSee('Aucune fiche publiée')
            ->assertDontSee('Random Forest (forêt aléatoire)');

        Fiche::query()->where('slug', 'random-forest')->update([
            'status' => 'publie',
            'reviewed_at' => now(),
        ]);

        $this->get(route('glossary.show', $term))
            ->assertOk()
            ->assertSee('Random Forest (forêt aléatoire)');
    }

    public function test_glossary_search_matches_accents_and_synonyms(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)
            ->get(route('glossary.index', ['q' => 'PCA']))
            ->assertOk()
            ->assertSee('Analyse en composantes principales (ACP)')
            ->assertSee('nouveaux axes synthétiques');
    }

    public function test_fiche_prose_links_glossary_terms_with_keyboard_accessible_definitions(): void
    {
        $member = User::factory()->create();
        $fiche = Fiche::query()->where('slug', 'random-forest')->firstOrFail();
        $fiche->update([
            'status' => 'publie',
            'reviewed_at' => now(),
        ]);

        $this->actingAs($member)
            ->get(route('fiches.show', $fiche))
            ->assertOk()
            ->assertSee('class="glossary-term" tabindex="0"', false)
            ->assertSee('title="Découpage qui conserve approximativement la proportion de chaque classe', false);
    }

    public function test_global_search_returns_glossary_and_methodology_groups(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)
            ->getJson(route('search.suggestions', ['q' => 'catégorie']))
            ->assertOk()
            ->assertJsonPath('groups.parcours.0.title', 'Prédire une catégorie')
            ->assertJsonPath('groups.glossaire.0.title', 'Classification');
    }
}
