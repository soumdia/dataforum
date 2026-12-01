<?php

namespace Tests\Feature;

use App\Models\Fiche;
use App\Models\FicheReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FicheReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_report_an_error_on_a_published_fiche(): void
    {
        $member = User::factory()->create();
        $fiche = $this->publishedFiche();

        $this->actingAs($member)
            ->get(route('fiches.show', $fiche))
            ->assertSee('Signaler une erreur')
            ->assertSee('Ajouter une variante');

        $this->post(route('fiches.reports.store', $fiche), [
            'kind' => 'obsolete',
            'section' => 'code',
            'message' => 'Le paramètre max_features n’accepte plus la valeur auto.',
        ])->assertRedirect(route('fiches.show', $fiche).'#signaler');

        $this->assertDatabaseHas('fiche_reports', [
            'fiche_id' => $fiche->id,
            'user_id' => $member->id,
            'kind' => 'obsolete',
            'status' => 'ouvert',
        ]);
    }

    public function test_reports_are_refused_on_drafts_and_for_pending_accounts(): void
    {
        $this->markAsDraft('acp');
        $draft = Fiche::query()->where('slug', 'acp')->firstOrFail();
        $payload = ['kind' => 'erreur', 'section' => 'code', 'message' => 'Une erreur dans le code de la fiche.'];

        $this->actingAs(User::factory()->create())
            ->post(route('fiches.reports.store', $draft), $payload)
            ->assertNotFound();

        $this->actingAs(User::factory()->pending()->create())
            ->post(route('fiches.reports.store', $this->publishedFiche()), $payload)
            ->assertRedirect(route('account.status'));

        $this->assertDatabaseCount('fiche_reports', 0);
    }

    public function test_report_messages_containing_secrets_are_not_stored(): void
    {
        $fiche = $this->publishedFiche();

        $this->actingAs(User::factory()->create())
            ->from(route('fiches.show', $fiche))
            ->post(route('fiches.reports.store', $fiche), [
                'kind' => 'erreur',
                'section' => 'code',
                'message' => 'Chez moi cela marche avec api_key = "sk-abcdefghijklmnopqrstuvwxyz123456".',
            ])
            ->assertSessionHasErrorsIn('report', ['message']);

        $this->assertDatabaseCount('fiche_reports', 0);
    }

    public function test_only_committee_can_close_reports_and_a_note_is_required(): void
    {
        $fiche = $this->publishedFiche();
        $author = User::factory()->create();
        $report = FicheReport::create([
            'fiche_id' => $fiche->id,
            'user_id' => $author->id,
            'kind' => 'erreur',
            'section' => 'code',
            'message' => 'La ligne 12 provoque une erreur.',
            'status' => 'ouvert',
        ]);

        $this->actingAs($author)->get(route('committee.reports.index'))->assertForbidden();
        $this->patch(route('committee.reports.update', $report), ['status' => 'traite', 'resolution_note' => 'Corrigé.'])
            ->assertForbidden();

        $reviewer = User::factory()->create();
        $reviewer->assignRole('comite');

        $this->actingAs($reviewer)
            ->get(route('committee.reports.index'))
            ->assertOk()
            ->assertSee('La ligne 12 provoque une erreur.');

        $this->patch(route('committee.reports.update', $report), ['status' => 'traite', 'resolution_note' => ''])
            ->assertSessionHasErrors('resolution_note');

        $this->patch(route('committee.reports.update', $report), [
            'status' => 'traite',
            'resolution_note' => 'Ligne corrigée dans la variante Python.',
        ])->assertRedirect(route('committee.reports.index'));

        $report->refresh();
        $this->assertSame('traite', $report->status);
        $this->assertSame($reviewer->id, $report->handled_by);
        $this->assertNotNull($report->handled_at);
    }

    public function test_reports_are_exported_and_deleted_with_the_account(): void
    {
        $fiche = $this->publishedFiche();
        $member = User::factory()->create();
        FicheReport::create([
            'fiche_id' => $fiche->id,
            'user_id' => $member->id,
            'kind' => 'peu_clair',
            'section' => 'principe',
            'message' => 'Le principe mériterait un exemple.',
            'status' => 'ouvert',
        ]);

        $this->actingAs($member)
            ->get(route('account.export'))
            ->assertOk()
            ->assertJsonPath('fiche_reports.0.message', 'Le principe mériterait un exemple.');

        $this->delete(route('account.destroy'), [
            'password' => 'password',
            'confirm_deletion' => '1',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseCount('fiche_reports', 0);
    }

    private function publishedFiche(): Fiche
    {
        $fiche = Fiche::query()->where('slug', 'random-forest')->firstOrFail();
        $fiche->update(['status' => 'publie', 'reviewed_at' => now()]);

        return $fiche;
    }
}
