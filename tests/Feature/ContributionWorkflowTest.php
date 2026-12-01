<?php

namespace Tests\Feature;

use App\Models\Fiche;
use App\Models\Soumission;
use App\Models\User;
use App\Notifications\SubmissionReceived;
use App\Notifications\SubmissionReviewed;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ContributionWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_approved_member_can_submit_a_new_contribution_for_review(): void
    {
        Notification::fake();

        $author = User::factory()->create();
        $reviewer = User::factory()->create();
        $reviewer->assignRole('comite');

        $response = $this->actingAs($author)->post(route('contributions.store'), $this->newContribution());

        $soumission = Soumission::query()->firstOrFail();
        $response->assertRedirect(route('contributions.show', $soumission));
        $this->assertSame(Soumission::STATUS_PENDING, $soumission->status);
        $this->assertSame('Analyse de données reproductible', $soumission->title);
        $this->assertTrue($soumission->privacy_confirmed_at !== null);
        Notification::assertSentTo($reviewer, SubmissionReceived::class);
    }

    public function test_submission_and_review_notifications_are_stored_in_the_notification_inbox(): void
    {
        $author = User::factory()->create();
        $reviewer = User::factory()->create();
        $reviewer->assignRole('comite');

        $this->actingAs($author)->post(route('contributions.store'), $this->newContribution());
        $soumission = Soumission::query()->firstOrFail();

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $reviewer->id,
            'type' => SubmissionReceived::class,
        ]);

        $this->actingAs($reviewer)
            ->patch(route('committee.submissions.review', $soumission), ['decision' => 'valider']);

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $author->id,
            'type' => SubmissionReviewed::class,
        ]);
    }

    public function test_submission_is_blocked_when_it_contains_a_secret_without_echoing_its_value(): void
    {
        $author = User::factory()->create();
        $secret = 'never-display-this-secret-987';
        $data = $this->newContribution([
            'type' => 'invalid',
            'code' => '$api_key = "'.$secret.'"',
        ]);

        $response = $this->actingAs($author)
            ->from(route('contributions.create'))
            ->post(route('contributions.store'), $data);

        $response->assertRedirect(route('contributions.create'));
        $response->assertSessionHasErrors('confidentiality');
        $response->assertDontSee($secret);
        $this->assertStringNotContainsString($secret, serialize(session('_old_input', [])));
        $this->assertDatabaseCount('soumissions', 0);
    }

    public function test_only_the_author_can_see_a_private_submission_and_committee_can_open_the_review_queue(): void
    {
        $author = User::factory()->create();
        $otherMember = User::factory()->create();
        $committee = User::factory()->create();
        $committee->assignRole('comite');
        $soumission = $this->makeSubmission($author);

        $this->actingAs($author)
            ->get(route('contributions.index'))
            ->assertOk();

        $this->actingAs($author)
            ->get(route('contributions.show', $soumission))
            ->assertOk();

        $this->actingAs($otherMember)
            ->get(route('contributions.show', $soumission))
            ->assertNotFound();

        $this->actingAs($committee)
            ->get(route('committee.submissions.index'))
            ->assertOk();

        $this->actingAs($committee)
            ->get(route('committee.submissions.show', $soumission))
            ->assertOk();

        $this->actingAs($otherMember)
            ->get(route('committee.submissions.index'))
            ->assertForbidden();
    }

    public function test_committee_must_comment_on_corrections_and_author_cannot_approve_their_own_submission(): void
    {
        $author = User::factory()->create();
        $author->assignRole('comite');
        $soumission = $this->makeSubmission($author);

        $this->actingAs($author)
            ->patch(route('committee.submissions.review', $soumission), ['decision' => 'valider'])
            ->assertForbidden();

        $reviewer = User::factory()->create();
        $reviewer->assignRole('comite');

        $this->actingAs($reviewer)
            ->from(route('committee.submissions.show', $soumission))
            ->patch(route('committee.submissions.review', $soumission), ['decision' => 'corrections'])
            ->assertSessionHasErrors('comment');

        $this->actingAs($reviewer)
            ->patch(route('committee.submissions.review', $soumission), [
                'decision' => 'corrections',
                'comment' => 'Veuillez préciser les hypothèses et documenter les limites.',
            ])
            ->assertRedirect(route('committee.submissions.show', $soumission));

        $this->assertSame(Soumission::STATUS_CORRECTIONS, $soumission->fresh()->status);
        $this->assertDatabaseHas('soumission_commentaires', [
            'soumission_id' => $soumission->id,
            'decision' => 'corrections',
        ]);

        $this->actingAs($author)
            ->get(route('contributions.edit', $soumission))
            ->assertOk();

        $this->actingAs($author)
            ->patch(route('contributions.update', $soumission), $this->newContribution())
            ->assertRedirect(route('contributions.show', $soumission));

        $this->assertSame(Soumission::STATUS_PENDING, $soumission->fresh()->status);
    }

    public function test_committee_can_approve_a_submission_and_publish_its_fiche_and_code(): void
    {
        Notification::fake();

        $author = User::factory()->create();
        $reviewer = User::factory()->create();
        $reviewer->assignRole('comite');
        $soumission = $this->makeSubmission($author);

        $this->actingAs($reviewer)
            ->patch(route('committee.submissions.review', $soumission), [
                'decision' => 'valider',
            ])
            ->assertRedirect(route('committee.submissions.show', $soumission));

        $soumission->refresh();
        $fiche = Fiche::query()->findOrFail($soumission->published_fiche_id);
        $this->assertSame(Soumission::STATUS_PUBLISHED, $soumission->status);
        $this->assertSame('publie', $fiche->status);
        $this->assertNotNull($fiche->reviewed_at);
        $this->assertSame('python', $fiche->variants->first()->language);
        $this->actingAs($author)
            ->get(route('fiches.show', $fiche))
            ->assertOk();
        Notification::assertSentTo($author, SubmissionReviewed::class);
    }

    public function test_duplicate_search_returns_only_indexed_published_fiches(): void
    {
        $member = User::factory()->create();
        $fiche = $this->makePublishedFiche();
        $fiche->searchable();

        $this->actingAs($member)
            ->getJson(route('contributions.duplicates', ['q' => 'analyse de données']))
            ->assertOk()
            ->assertJsonPath('fiches.0.id', $fiche->id)
            ->assertJsonPath('fiches.0.title', $fiche->title);
    }

    public function test_member_can_propose_and_committee_can_approve_a_variant_of_a_published_fiche(): void
    {
        $author = User::factory()->create();
        $reviewer = User::factory()->create();
        $reviewer->assignRole('comite');
        $fiche = $this->makePublishedFiche();
        $data = [
            'type' => 'variante',
            'target_fiche_id' => $fiche->id,
            'language' => 'R',
            'libraries' => 'stats',
            'code' => 'result <- c(1, 2, 3)',
            'explanation' => 'Cette variante montre la création d’un vecteur numérique simple.',
            'parameters' => '',
            'sample_output' => '',
            'privacy_confirmed' => '1',
        ];

        $this->actingAs($author)
            ->get(route('contributions.create', ['type' => 'variante', 'fiche' => $fiche->id]))
            ->assertOk();

        $this->actingAs($author)
            ->post(route('contributions.store'), $data)
            ->assertRedirect();

        $soumission = Soumission::query()->firstOrFail();
        $this->actingAs($reviewer)
            ->patch(route('committee.submissions.review', $soumission), ['decision' => 'valider'])
            ->assertRedirect();

        $this->assertSame($fiche->id, $soumission->fresh()->published_fiche_id);
        $this->assertSame(1, $fiche->variants()->count());
        $this->assertSame('r', $fiche->variants()->first()->language);
    }

    private function newContribution(array $overrides = []): array
    {
        return array_replace([
            'type' => 'nouvelle',
            'title' => 'Analyse de données reproductible',
            'summary' => 'Une méthode simple pour analyser des observations avec un exemple complet.',
            'principle' => 'Cette méthode décrit une approche reproductible, ses hypothèses et les étapes essentielles.',
            'when_to_use' => "Pour explorer un jeu de données public.\nPour comparer des observations.",
            'when_to_avoid' => 'Lorsque les hypothèses de la méthode ne sont pas satisfaites.',
            'result_reading' => 'Les résultats doivent être interprétés en tenant compte des hypothèses et des limites.',
            'report_sentence' => '',
            'common_errors' => 'Ne pas vérifier les hypothèses avant de conclure.',
            'level' => 'debutant',
            'language' => 'Python',
            'libraries' => 'numpy, pandas',
            'code' => "import pandas as pd\nresult = pd.DataFrame({'x': [1, 2]})",
            'explanation' => 'Cet exemple construit un petit tableau pour illustrer le format des données.',
            'parameters' => '',
            'sample_output' => '',
            'privacy_confirmed' => '1',
        ], $overrides);
    }

    private function makeSubmission(User $author): Soumission
    {
        $data = $this->newContribution();

        return Soumission::query()->create([
            'author_id' => $author->id,
            'type' => 'nouvelle',
            'title' => $data['title'],
            'content' => [
                'summary' => $data['summary'],
                'principle' => $data['principle'],
                'when_to_use' => ['Pour explorer un jeu de données public.'],
                'when_to_avoid' => ['Lorsque les hypothèses ne sont pas satisfaites.'],
                'result_reading' => $data['result_reading'],
                'report_sentence' => null,
                'common_errors' => ['Ne pas vérifier les hypothèses.'],
                'level' => 'debutant',
                'language' => 'Python',
                'libraries' => ['numpy', 'pandas'],
                'code' => $data['code'],
                'sample_output' => null,
                'explanation' => $data['explanation'],
                'parameters' => [],
            ],
            'status' => Soumission::STATUS_PENDING,
            'privacy_confirmed_at' => now(),
            'submitted_at' => now(),
        ]);
    }

    private function makePublishedFiche(): Fiche
    {
        return Fiche::query()->create([
            'slug' => 'fiche-publiee-reference',
            'title' => 'Analyse de données de référence',
            'summary' => 'Une fiche publiée utilisée pour vérifier la recherche et les variantes.',
            'principle' => 'La méthode présente une analyse reproductible avec des exemples vérifiables.',
            'when_to_use' => ['Quand les données sont prêtes à analyser.'],
            'when_to_avoid' => ['Quand les hypothèses ne sont pas satisfaites.'],
            'result_reading' => 'Interpréter les résultats en respectant les limites de la méthode.',
            'common_errors' => ['Oublier de vérifier les hypothèses.'],
            'level' => 'debutant',
            'status' => 'publie',
            'reviewed_at' => now(),
        ]);
    }
}
