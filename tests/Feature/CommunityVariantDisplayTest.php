<?php

namespace Tests\Feature;

use App\Models\Fiche;
use App\Models\Soumission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class CommunityVariantDisplayTest extends TestCase
{
    use RefreshDatabase;

    public function test_reference_fiches_are_published_and_an_accepted_variant_is_shown_next_to_them(): void
    {
        Notification::fake();
        $fiche = Fiche::query()->where('slug', 'anova')->firstOrFail();
        $this->assertSame('publie', $fiche->status);

        $member = User::factory()->create(['preferred_language' => 'r']);
        $this->actingAs($member)->post(route('contributions.store'), [
            'type' => 'variante',
            'target_fiche_id' => $fiche->id,
            'language' => 'R',
            'libraries' => 'stats',
            'code' => "modele <- aov(weight ~ group, data = PlantGrowth)\nsummary(modele)",
            'explanation' => 'Une variante plus courte de l’ANOVA, avec la fonction aov de R.',
            'privacy_confirmed' => '1',
        ])->assertRedirect();

        $soumission = Soumission::query()->latest('id')->firstOrFail();
        $reviewer = User::factory()->create();
        $reviewer->assignRole('comite');

        $this->actingAs($reviewer)->patch(route('committee.submissions.review', $soumission), [
            'decision' => 'valider',
            'comment' => 'Code exécuté, variante acceptée.',
        ])->assertRedirect();

        $variant = $fiche->variants()->where('slug', 'like', 'contribution-%')->firstOrFail();
        $this->assertSame('r', $variant->language);

        $this->actingAs($member)
            ->get(route('fiches.show', $fiche))
            ->assertOk()
            ->assertSee('2 variantes R')
            ->assertSee('Contribution 1')
            ->assertSee(route('fiches.show', ['fiche' => $fiche, 'variante' => $variant->slug]), false);

        $this->get(route('fiches.show', ['fiche' => $fiche, 'variante' => $variant->slug]))
            ->assertOk()
            ->assertSee('aov(weight ~ group, data = PlantGrowth)', false);
    }
}
