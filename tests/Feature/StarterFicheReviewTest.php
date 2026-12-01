<?php

namespace Tests\Feature;

use App\Models\Fiche;
use App\Models\GlossaryTerm;
use App\Models\User;
use Database\Seeders\FichesSeeder;
use Database\Seeders\GlossarySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StarterFicheReviewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Le contenu de référence est publié : on simule ici des fiches remises en revue.
        $this->markAsDraft('random-forest', 'acp');
    }

    public function test_only_committee_members_can_open_the_editorial_review_queue(): void
    {
        $member = User::factory()->create();
        $committee = User::factory()->create();
        $committee->assignRole('comite');

        $this->get(route('committee.fiches.index'))
            ->assertRedirect(route('login'));

        $this->actingAs($member)
            ->get(route('committee.fiches.index'))
            ->assertForbidden();

        $this->actingAs($committee)
            ->get(route('committee.fiches.index'))
            ->assertOk()
            ->assertSee('Revue éditoriale des fiches');

        $this->get(route('committee.fiches.index', ['q' => 'Random']))
            ->assertOk()
            ->assertSee('Random Forest — forêt aléatoire')
            ->assertDontSee('Régression linéaire simple');

        $this->get(route('fiches.show', $this->starterFiche()))
            ->assertOk()
            ->assertSee('Brouillon — revue à effectuer');

        $this->get(route('committee.fiches.show', $this->starterFiche()))
            ->assertOk()
            ->assertSee('À confirmer avant publication')
            ->assertSee('Historique des révisions');

        $this->get(route('committee.fiches.edit', $this->starterFiche()))
            ->assertOk()
            ->assertSee('Enregistrer les corrections');

        $this->actingAs($member)
            ->get(route('fiches.show', $this->starterFiche()))
            ->assertNotFound();
    }

    public function test_committee_can_edit_a_draft_and_archive_its_previous_content(): void
    {
        $reviewer = $this->committeeMember();
        $fiche = $this->starterFiche();
        $payload = $this->editorialPayload($fiche);
        $originalCode = $payload['variants'][0]['code'];
        $payload['title'] = 'Titre corrigé par le comité';
        $payload['variants'][0]['code'] .= "\n# Ligne ajoutée après revue";
        $payload['variants'][0]['explanations'][0]['explanation'] = 'Explication corrigée et détaillée par le comité.';
        $payload['variants'][0]['parameters'][0]['role'] = 'Rôle précisé après la revue éditoriale.';
        $payload['reason'] = 'Correction du titre, du code et des explications pédagogiques.';

        $this->actingAs($reviewer)
            ->patch(route('committee.fiches.update', $fiche), $payload)
            ->assertRedirect(route('committee.fiches.show', $fiche));

        $fiche->refresh();
        $fiche->load('variants.explanations', 'variants.parameters');
        $this->assertSame('brouillon', $fiche->status);
        $this->assertSame('Titre corrigé par le comité', $fiche->title);
        $this->assertStringContainsString('# Ligne ajoutée après revue', $fiche->variants[0]->code);
        $this->assertSame('Explication corrigée et détaillée par le comité.', $fiche->variants[0]->explanations[0]->explanation);
        $this->assertSame('Rôle précisé après la revue éditoriale.', $fiche->variants[0]->parameters[0]->role);

        $revision = $fiche->revisions()->firstOrFail();
        $this->assertSame('modifiee', $revision->decision);
        $this->assertSame('Contenu modifié', $revision->decision_label);
        $this->assertSame('Random Forest — forêt aléatoire', $revision->content_snapshot['title']);
        $this->assertSame($originalCode, $revision->content_snapshot['variants'][0]['code']);
    }

    public function test_editorial_content_updates_are_checked_for_secrets_and_valid_line_ranges(): void
    {
        $reviewer = $this->committeeMember();
        $fiche = $this->starterFiche();
        $secret = 'never-display-this-secret-987';
        $payload = $this->editorialPayload($fiche);
        $payload['variants'][0]['code'] .= "\n".'$api_key = "'.$secret.'"';

        $response = $this->actingAs($reviewer)
            ->from(route('committee.fiches.edit', $fiche))
            ->patch(route('committee.fiches.update', $fiche), $payload);

        $response->assertRedirect(route('committee.fiches.edit', $fiche))
            ->assertSessionHasErrors('confidentiality')
            ->assertDontSee($secret);
        $this->assertStringNotContainsString($secret, serialize(session('_old_input', [])));
        $this->assertDatabaseCount('fiche_revisions', 0);

        $payload = $this->editorialPayload($fiche);
        $payload['variants'][0]['explanations'][0]['line_start'] = 999;
        $payload['variants'][0]['explanations'][0]['line_end'] = 1000;

        $this->from(route('committee.fiches.edit', $fiche))
            ->patch(route('committee.fiches.update', $fiche), $payload)
            ->assertSessionHasErrors('variants.0.explanations.0.line_end');

        $this->assertDatabaseCount('fiche_revisions', 0);
    }

    public function test_corrections_are_recorded_without_publishing_the_fiche(): void
    {
        $reviewer = $this->committeeMember();
        $fiche = $this->starterFiche();
        $reason = 'Préciser le choix des métriques et les limites de l’exemple.';

        $this->actingAs($reviewer)
            ->patch(route('committee.fiches.review', $fiche), [
                'decision' => 'corrections',
                'reason' => $reason,
            ])
            ->assertRedirect(route('committee.fiches.show', $fiche));

        $fiche->refresh();
        $this->assertSame('brouillon', $fiche->status);
        $this->assertNull($fiche->reviewed_at);
        $this->assertDatabaseHas('fiche_revisions', [
            'fiche_id' => $fiche->id,
            'reviewer_id' => $reviewer->id,
            'reviewer_name' => $reviewer->name,
            'decision' => 'corrections',
            'reason' => $reason,
        ]);
        $this->assertSame('brouillon', $fiche->revisions()->firstOrFail()->content_snapshot['status']);
    }

    public function test_publication_requires_all_editorial_checks_and_archives_the_reviewed_content(): void
    {
        $reviewer = $this->committeeMember();
        $fiche = $this->starterFiche();

        $this->actingAs($reviewer)
            ->from(route('committee.fiches.show', $fiche))
            ->patch(route('committee.fiches.review', $fiche), [
                'decision' => 'valider',
                'reason' => 'La fiche est prête à être mise à disposition des membres.',
            ])
            ->assertSessionHasErrors([
                'checks.code',
                'checks.pedagogy',
                'checks.limits',
                'checks.privacy',
            ]);

        $this->assertSame('brouillon', $fiche->fresh()->status);
        $this->assertDatabaseCount('fiche_revisions', 0);

        $this->patch(route('committee.fiches.review', $fiche), [
            'decision' => 'valider',
            'reason' => 'Le code et les explications ont été relus avant publication.',
            'checks' => [
                'code' => '1',
                'pedagogy' => '1',
                'limits' => '1',
                'privacy' => '1',
            ],
        ])
            ->assertRedirect(route('committee.fiches.show', $fiche));

        $fiche->refresh();
        $this->assertSame('publie', $fiche->status);
        $this->assertNotNull($fiche->reviewed_at);

        $revision = $fiche->revisions()->firstOrFail();
        $this->assertSame('valider', $revision->decision);
        $this->assertSame('brouillon', $revision->content_snapshot['status']);
        $this->assertSame($fiche->title, $revision->content_snapshot['title']);
        $this->assertNotEmpty($revision->content_snapshot['variants'][0]['code']);
        $this->assertSame('1', $revision->checklist['code']);

        $member = User::factory()->create();
        $this->actingAs($member)
            ->get(route('fiches.show', $fiche))
            ->assertOk()
            ->assertSee($fiche->title);

        $this->actingAs($reviewer)
            ->patch(route('committee.fiches.review', $fiche), [
                'decision' => 'valider',
                'reason' => 'Revue répétée interdite.',
                'checks' => [
                    'code' => '1',
                    'pedagogy' => '1',
                    'limits' => '1',
                    'privacy' => '1',
                ],
            ])
            ->assertStatus(409);

        $this->get(route('committee.fiches.edit', $fiche))
            ->assertNotFound();
        $this->patch(route('committee.fiches.update', $fiche), [])
            ->assertStatus(409);

        $this->assertDatabaseCount('fiche_revisions', 1);
    }

    public function test_reseeding_preserves_published_and_reviewed_draft_content(): void
    {
        $reviewer = $this->committeeMember();
        $published = $this->starterFiche();
        $published->update([
            'title' => 'Titre relu par le comité',
            'status' => 'publie',
            'reviewed_at' => now(),
        ]);
        $published->variants()->firstOrFail()->update(['code' => '# code relu']);
        $published->taxonomies()->detach();

        $term = GlossaryTerm::query()->where('slug', 'classification')->firstOrFail();
        $term->fiches()->detach($published);

        $published->revisions()->create([
            'reviewer_id' => $reviewer->id,
            'reviewer_name' => $reviewer->name,
            'decision' => 'valider',
            'reason' => 'Contenu relu pour le test de réensemencement.',
            'content_snapshot' => ['title' => 'Avant publication'],
            'checklist' => [],
            'reviewed_at' => now(),
        ]);

        $reviewedDraft = Fiche::query()->where('slug', 'acp')->firstOrFail();
        $reviewedDraft->update(['title' => 'Titre en cours de correction']);
        $reviewedDraft->revisions()->create([
            'reviewer_id' => $reviewer->id,
            'reviewer_name' => $reviewer->name,
            'decision' => 'corrections',
            'reason' => 'Ajouter les hypothèses de l’ACP.',
            'content_snapshot' => ['title' => 'Avant corrections'],
            'checklist' => null,
            'reviewed_at' => now(),
        ]);

        app(FichesSeeder::class)->run();
        app(GlossarySeeder::class)->run();

        $this->assertSame('Titre relu par le comité', $published->fresh()->title);
        $this->assertSame('publie', $published->fresh()->status);
        $this->assertSame('# code relu', $published->variants()->firstOrFail()->code);
        $this->assertCount(0, $published->fresh()->taxonomies);
        $this->assertFalse($term->fresh()->fiches()->whereKey($published->id)->exists());
        $this->assertSame('Titre en cours de correction', $reviewedDraft->fresh()->title);
        $this->assertSame('brouillon', $reviewedDraft->fresh()->status);
    }

    private function committeeMember(): User
    {
        $user = User::factory()->create();
        $user->assignRole('comite');

        return $user;
    }

    private function starterFiche(): Fiche
    {
        return Fiche::query()->where('slug', 'random-forest')->firstOrFail();
    }

    private function editorialPayload(Fiche $fiche): array
    {
        $fiche->load(['variants.explanations', 'variants.parameters']);

        return [
            'reason' => 'Mise à jour éditoriale à examiner par le comité.',
            'privacy_confirmed' => '1',
            'title' => $fiche->title,
            'summary' => $fiche->summary,
            'principle' => $fiche->principle,
            'when_to_use' => implode("\n", $fiche->when_to_use),
            'when_to_avoid' => implode("\n", $fiche->when_to_avoid),
            'result_reading' => $fiche->result_reading,
            'report_sentence' => $fiche->report_sentence,
            'common_errors' => implode("\n", $fiche->common_errors),
            'level' => $fiche->level,
            'program_part' => $fiche->program_part,
            'visualization' => $fiche->visualization,
            'variants' => $fiche->variants->map(fn ($variant): array => [
                'id' => $variant->id,
                'libraries' => implode("\n", $variant->libraries ?? []),
                'target_versions' => implode("\n", $variant->target_versions ?? []),
                'tested_versions' => implode("\n", $variant->tested_versions ?? []),
                'code' => $variant->code,
                'sample_output' => $variant->sample_output,
                'explanations' => $variant->explanations->map(fn ($explanation): array => [
                    'id' => $explanation->id,
                    'title' => $explanation->title,
                    'explanation' => $explanation->explanation,
                    'line_start' => $explanation->line_start,
                    'line_end' => $explanation->line_end,
                ])->all(),
                'parameters' => $variant->parameters->map(fn ($parameter): array => [
                    'id' => $parameter->id,
                    'name' => $parameter->name,
                    'role' => $parameter->role,
                    'effect_if_increased' => $parameter->effect_if_increased,
                    'starting_value' => $parameter->starting_value,
                ])->all(),
            ])->all(),
        ];
    }
}
