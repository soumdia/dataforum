<?php

namespace Tests\Feature;

use App\Models\Fiche;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_suggestions_hide_drafts_and_expand_abbreviations_for_members(): void
    {
        config(['scout.driver' => 'collection']);
        $this->markAllAsDraft();
        $member = User::factory()->create();

        $this->actingAs($member)
            ->getJson(route('search.suggestions', ['q' => 'Random Forest']))
            ->assertOk()
            ->assertJsonPath('fiches', []);

        Fiche::query()->where('slug', 'random-forest')->update([
            'status' => 'publie',
            'reviewed_at' => now(),
        ]);

        $this->getJson(route('search.suggestions', ['q' => 'RF']))
            ->assertOk()
            ->assertJsonPath('fiches.0.title', 'Random Forest — forêt aléatoire')
            ->assertJsonPath('groups.parcours', [])
            ->assertJsonPath('groups.glossaire', []);
    }

    public function test_search_page_filters_published_fiches_by_language_and_library(): void
    {
        config(['scout.driver' => 'collection']);
        $member = User::factory()->create();
        Fiche::query()->where('slug', 'random-forest')->update([
            'status' => 'publie',
            'reviewed_at' => now(),
        ]);

        $this->actingAs($member)
            ->get(route('search.index', [
                'q' => 'Random Forest',
                'language' => 'python',
                'library' => 'scikit-learn',
            ]))
            ->assertOk()
            ->assertSee('Random Forest — forêt aléatoire');

        $this->get(route('search.index', [
            'q' => 'Random Forest',
            'language' => 'python',
            'library' => 'randomForest',
        ]))
            ->assertOk()
            ->assertSee('Forêt aléatoire')
            ->assertDontSee('Random Forest — forêt aléatoire');
    }

    public function test_search_is_restricted_to_verified_approved_members_and_two_character_queries(): void
    {
        $this->get(route('search.index'))
            ->assertRedirect(route('login'));

        $pending = User::factory()->pending()->create();
        $this->actingAs($pending)
            ->get(route('search.index'))
            ->assertRedirect(route('account.status'));

        $member = User::factory()->create();
        $this->actingAs($member)
            ->getJson(route('search.suggestions', ['q' => 'R']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('q');
    }

    public function test_search_synonym_management_is_available_to_admins_only(): void
    {
        $admin = User::query()->where('email', 'admin@dataforum.test')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/search-synonyms')
            ->assertOk()
            ->assertSee('Synonymes de recherche')
            ->assertSee('Random Forest');

        $member = User::factory()->create();

        $this->actingAs($member)
            ->get('/admin/search-synonyms')
            ->assertForbidden();
    }
}
