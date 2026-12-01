<?php

namespace Tests\Feature;

use App\Models\Fiche;
use App\Models\User;
use App\Services\SearchSuggestionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SearchSuggestionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Fiche::query()->update(['status' => 'publie', 'reviewed_at' => now()]);
        Cache::forget('dataforum.search.vocabulary');
    }

    public function test_typos_are_corrected_from_the_site_vocabulary(): void
    {
        $service = app(SearchSuggestionService::class);

        $this->assertContains('Random Forest', $service->didYouMean('randon forest'));
        $this->assertContains('XGBoost', $service->didYouMean('xgbost'));
        $this->assertContains('régression linéaire', $service->didYouMean('regresion lineaire'));
        $this->assertSame([], $service->didYouMean('zzzzqqq'));
    }

    public function test_empty_search_offers_suggestions_related_fiches_and_a_contribution_link(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('search.index', ['q' => 'xgbost']))
            ->assertOk()
            ->assertSee('Vouliez-vous dire')
            ->assertSee('XGBoost')
            ->assertSee('Des fiches qui pourraient vous aider')
            ->assertSee(route('contributions.create', ['titre' => 'xgbost']), false);
    }

    public function test_contribution_form_is_prefilled_from_an_empty_search(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('contributions.create', ['titre' => 'Régression quantile']))
            ->assertOk()
            ->assertSee('value="Régression quantile"', false);
    }
}
