<?php

namespace Tests\Feature;

use App\Models\Fiche;
use App\Models\FicheLink;
use App\Models\User;
use Database\Seeders\FichesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FicheContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_fiches_have_complete_python_and_r_drafts(): void
    {
        $this->seed(FichesSeeder::class);

        $fiches = Fiche::query()->with(['variants.explanations', 'variants.parameters', 'taxonomies'])->get();

        $this->assertGreaterThanOrEqual(60, $fiches->count());
        $this->assertGreaterThan(0, FicheLink::query()->count());

        foreach ($fiches as $fiche) {
            $this->assertSame('publie', $fiche->status, $fiche->slug);
            $this->assertNotNull($fiche->reviewed_at, $fiche->slug);
            $this->assertContains($fiche->level, FichesSeeder::LEVELS, $fiche->slug);
            $this->assertNotEmpty($fiche->summary, $fiche->slug);
            $this->assertNotEmpty($fiche->result_reading, $fiche->slug);
            if ($fiche->visualization !== null) {
                $this->assertTrue(
                    view()->exists('fiches.partials.diagrams.'.$fiche->visualization)
                        || in_array($fiche->visualization, ['random-forest', 'pca', 'logistic-regression', 'k-means', 'train-test-split'], true),
                    "Illustration inconnue pour {$fiche->slug} : {$fiche->visualization}",
                );
            }
            $this->assertNotEmpty($fiche->principle);
            $this->assertNotEmpty($fiche->when_to_use);
            $this->assertNotEmpty($fiche->when_to_avoid);
            $this->assertNotEmpty($fiche->common_errors);
            $this->assertCount(2, $fiche->variants);
            $this->assertNotEmpty($fiche->taxonomies);
            $this->assertEqualsCanonicalizing(['python', 'r'], $fiche->variants->pluck('language')->all());

            foreach ($fiche->variants as $variant) {
                $this->assertNotEmpty($variant->code);
                $this->assertNotEmpty($variant->sample_output);
                $this->assertNotEmpty($variant->tested_versions);
                $this->assertNotEmpty($variant->explanations);
                $this->assertNotEmpty($variant->parameters);

                $lineCount = substr_count($variant->code, "\n") + 1;
                foreach ($variant->explanations as $explanation) {
                    $this->assertGreaterThanOrEqual(1, $explanation->line_start);
                    $this->assertGreaterThanOrEqual($explanation->line_start, $explanation->line_end);
                    $this->assertLessThanOrEqual($lineCount, $explanation->line_end);
                }
            }
        }
    }

    public function test_draft_fiches_are_hidden_from_members_but_available_to_admins(): void
    {
        $this->markAllAsDraft();
        $member = User::factory()->create();
        $fiche = Fiche::query()->where('slug', 'random-forest')->firstOrFail();

        $this->actingAs($member)
            ->get(route('fiches.index'))
            ->assertOk()
            ->assertSee('Les fiches sont en préparation');

        $this->get(route('fiches.show', $fiche))->assertNotFound();

        $admin = User::query()->where('email', 'admin@dataforum.test')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('fiches.show', $fiche))
            ->assertOk()
            ->assertSee('Brouillon — revue à effectuer')
            ->assertSee('RandomForestClassifier')
            ->assertSee('Copier sans commentaires');
    }

    public function test_published_fiche_uses_and_saves_member_preferences(): void
    {
        $member = User::factory()->create();
        $fiche = Fiche::query()->where('slug', 'random-forest')->firstOrFail();
        $fiche->update(['status' => 'publie', 'reviewed_at' => now()]);

        $response = $this->actingAs($member)
            ->get(route('fiches.show', $fiche))
            ->assertOk()
            ->assertSee('Python')
            ->assertSee('Vérifiée le');

        $this->patch(route('account.preferences.update'), ['preferred_language' => 'r'])
            ->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $member->id, 'preferred_language' => 'r']);

        $this->get(route('fiches.show', $fiche))
            ->assertOk()
            ->assertSee('library(randomForest)')
            ->assertSee('aria-pressed="true"', false);

        $this->patch(route('account.preferences.update'), ['explanation_level' => 'essentiel'])
            ->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $member->id, 'explanation_level' => 'essentiel']);

        $this->patch(route('account.preferences.update'), ['theme' => 'light'])
            ->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $member->id, 'theme' => 'light']);
    }

    public function test_preferences_reject_unsupported_languages(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)
            ->patch(route('account.preferences.update'), ['preferred_language' => 'javascript'])
            ->assertSessionHasErrors('preferred_language');

        $this->assertSame('python', $member->fresh()->preferred_language);
    }

    public function test_preferences_reject_unsupported_themes(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)
            ->patch(route('account.preferences.update'), ['theme' => 'ultraviolet'])
            ->assertSessionHasErrors('theme');

        $this->assertSame('system', $member->fresh()->theme);
    }

    public function test_json_preference_updates_return_without_redirecting_the_patch(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)
            ->patchJson(route('account.preferences.update'), ['theme' => 'light'])
            ->assertOk()
            ->assertJson(['message' => 'Préférences enregistrées.']);

        $this->assertSame('light', $member->fresh()->theme);
    }
}
