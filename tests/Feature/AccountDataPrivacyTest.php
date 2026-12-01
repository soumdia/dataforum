<?php

namespace Tests\Feature;

use App\Models\Fiche;
use App\Models\FicheRevision;
use App\Models\Soumission;
use App\Models\SoumissionCommentaire;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountDataPrivacyTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_export_or_delete_account_data(): void
    {
        $this->get(route('account.data'))->assertRedirect(route('login'));
        $this->get(route('account.export'))->assertRedirect(route('login'));
        $this->delete(route('account.destroy'))->assertRedirect(route('login'));
    }

    public function test_member_can_download_only_their_own_account_data(): void
    {
        $member = User::factory()->create();
        $otherMember = User::factory()->create();
        $ownSubmission = $this->submission($member, 'Ma proposition privée');
        $this->submission($otherMember, 'Proposition d’un autre membre');

        $response = $this->actingAs($member)->get(route('account.export'));

        $response->assertOk()
            ->assertHeader('Cache-Control', 'no-store, private')
            ->assertHeader('Content-Type', 'application/json');

        $this->assertStringContainsString('attachment; filename="dataforum-export-', $response->headers->get('Content-Disposition'));

        $export = json_decode($response->getContent(), true, flags: JSON_THROW_ON_ERROR);

        $this->assertSame($member->email, $export['profile']['email']);
        $this->assertArrayNotHasKey('password', $export['profile']);
        $this->assertCount(1, $export['contributions']);
        $this->assertSame($ownSubmission->title, $export['contributions'][0]['title']);
        $this->assertStringNotContainsString('Proposition d’un autre membre', $response->getContent());
    }

    public function test_account_deletion_keeps_published_fiche_and_anonymizes_review_history(): void
    {
        $member = User::factory()->create(['password' => 'correct-password']);
        $otherMember = User::factory()->create();
        $fiche = Fiche::query()->where('slug', 'random-forest')->firstOrFail();
        $fiche->update(['status' => 'publie', 'reviewed_at' => now()]);

        $publishedSubmission = $this->submission($member, 'Contribution publiée', [
            'status' => Soumission::STATUS_PUBLISHED,
            'published_fiche_id' => $fiche->id,
        ]);
        $otherSubmission = $this->submission($otherMember, 'Contribution conservée');
        $comment = SoumissionCommentaire::query()->create([
            'soumission_id' => $otherSubmission->id,
            'user_id' => $member->id,
            'body' => 'Commentaire de revue à supprimer avec le compte.',
        ]);
        $revision = FicheRevision::query()->create([
            'fiche_id' => $fiche->id,
            'reviewer_id' => $member->id,
            'reviewer_name' => $member->name,
            'decision' => 'modifiee',
            'reason' => 'Correction de forme.',
            'content_snapshot' => ['title' => $fiche->title],
            'reviewed_at' => now(),
        ]);

        $member->favoriteFiches()->attach($fiche);

        $this->actingAs($member)
            ->delete(route('account.destroy'), [
                'password' => 'correct-password',
                'confirm_deletion' => '1',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['id' => $member->id]);
        $this->assertDatabaseMissing('soumissions', ['id' => $publishedSubmission->id]);
        $this->assertDatabaseHas('soumissions', ['id' => $otherSubmission->id]);
        $this->assertDatabaseHas('fiches', [
            'id' => $fiche->id,
            'status' => 'publie',
        ]);
        $this->assertDatabaseHas('fiche_revisions', [
            'id' => $revision->id,
            'reviewer_id' => null,
            'reviewer_name' => 'Compte supprimé',
        ]);
        $this->assertDatabaseMissing('soumission_commentaires', ['id' => $comment->id]);
        $this->assertDatabaseMissing('favorite_fiches', [
            'user_id' => $member->id,
            'fiche_id' => $fiche->id,
        ]);
    }

    public function test_deletion_requires_the_current_password_and_cannot_remove_the_last_admin(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)
            ->from(route('account.data'))
            ->delete(route('account.destroy'), [
                'password' => 'incorrect-password',
                'confirm_deletion' => '1',
            ])
            ->assertRedirect(route('account.data'))
            ->assertSessionHasErrors('password');

        $this->assertDatabaseHas('users', ['id' => $member->id]);

        $admin = User::query()->where('email', 'admin@dataforum.test')->firstOrFail();

        $this->actingAs($admin)
            ->from(route('account.data'))
            ->delete(route('account.destroy'), [
                'password' => 'password',
                'confirm_deletion' => '1',
            ])
            ->assertRedirect(route('account.data'))
            ->assertSessionHasErrors('confirm_deletion');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    private function submission(User $author, string $title, array $attributes = []): Soumission
    {
        return Soumission::query()->create(array_merge([
            'author_id' => $author->id,
            'type' => 'nouvelle',
            'title' => $title,
            'content' => ['principle' => 'Contenu de test.'],
            'status' => Soumission::STATUS_PENDING,
            'privacy_confirmed_at' => now(),
            'submitted_at' => now(),
        ], $attributes));
    }
}
