<?php

namespace Tests\Feature;

use App\Models\Fiche;
use App\Models\Taxonomy;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_are_reserved_to_approved_members(): void
    {
        $taxonomy = Taxonomy::query()->where('slug', 'objectif-classification')->firstOrFail();

        $this->get(route('categories.index'))->assertRedirect(route('login'));
        $this->get(route('categories.show', $taxonomy))->assertRedirect(route('login'));

        foreach (['en_attente', 'refuse', 'suspendu'] as $status) {
            $user = User::factory()->create(['account_status' => $status]);
            $this->actingAs($user)
                ->get(route('categories.show', $taxonomy))
                ->assertRedirect(route('account.status'));
        }
    }

    public function test_category_lists_only_published_fiches(): void
    {
        $this->markAllAsDraft();
        $taxonomy = Taxonomy::query()->where('slug', 'objectif-classification')->firstOrFail();
        $published = Fiche::query()->where('slug', 'random-forest')->firstOrFail();
        $published->update(['status' => 'publie', 'reviewed_at' => now()]);
        $draft = Fiche::query()->where('slug', 'regression-logistique')->firstOrFail();
        $this->assertTrue($draft->taxonomies()->whereKey($taxonomy->id)->exists());
        $this->assertSame('brouillon', $draft->status);

        $this->actingAs(User::factory()->create())
            ->get(route('categories.show', $taxonomy))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title)
            ->assertSee('1 fiche publiée');

        $this->get(route('categories.index'))
            ->assertOk()
            ->assertSee('Par objectif')
            ->assertSee('Classification');
    }

    public function test_legal_pages_are_public(): void
    {
        foreach (['legal.mentions', 'legal.privacy', 'legal.terms', 'legal.charter'] as $routeName) {
            $this->get(route($routeName))
                ->assertOk()
                ->assertSee('Version de travail');
        }

        $this->get(route('home'))->assertSee(route('legal.privacy'));
    }

    public function test_not_found_page_offers_search_and_paths_to_members(): void
    {
        $this->get('/page-qui-n-existe-pas')
            ->assertNotFound()
            ->assertSee('Cette page est une valeur aberrante')
            ->assertSee('Retour à l’accueil', false);

        $this->actingAs(User::factory()->create())
            ->get(route('fiches.show', 'fiche-inexistante'))
            ->assertNotFound()
            ->assertSee('Rechercher une fiche')
            ->assertSee('lancer le guide');
    }

    public function test_member_navigation_shows_content_entries(): void
    {
        $this->get(route('home'))->assertDontSee(route('categories.index').'"', false);

        $member = User::factory()->create();
        $this->actingAs($member)
            ->get(route('member.home'))
            ->assertOk()
            ->assertSee(route('categories.index'))
            ->assertSee(route('contributions.create'))
            ->assertDontSee(route('committee.submissions.index'));

        $member->assignRole('comite');
        $this->get(route('member.home'))->assertSee(route('committee.submissions.index'));
    }
}
