<?php

namespace Tests\Feature;

use App\Filament\Resources\FicheResource\Pages\ListFiches;
use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Models\ActivityLog;
use App\Models\Fiche;
use App\Models\FicheReport;
use App\Models\Soumission;
use App\Models\Taxonomy;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class CommitteeDomainsAndAdministrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_appoints_a_committee_member_with_domains_and_it_is_logged(): void
    {
        $admin = $this->admin();
        $member = User::factory()->create();
        $statistics = Taxonomy::query()->where('slug', 'domaine-statistique')->firstOrFail();

        $this->actingAs($admin);
        Livewire::test(ListUsers::class)
            ->callTableAction('toggleCommittee', $member, ['domains' => [$statistics->id]]);

        $this->assertTrue($member->fresh()->hasRole('comite'));
        $this->assertSame([$statistics->id], $member->fresh()->committeeDomains()->pluck('taxonomies.id')->all());
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'comite.nomme',
            'actor_id' => $admin->id,
            'subject_id' => $member->id,
        ]);

        Livewire::test(ListUsers::class)->callTableAction('toggleCommittee', $member->fresh());

        $this->assertFalse($member->fresh()->hasRole('comite'));
        $this->assertCount(0, $member->fresh()->committeeDomains);
        $this->assertDatabaseHas('activity_logs', ['action' => 'comite.retire', 'subject_id' => $member->id]);
    }

    public function test_reviewers_see_submissions_of_their_domain_first(): void
    {
        $statistics = Taxonomy::query()->where('slug', 'domaine-statistique')->firstOrFail();
        $machineLearning = Taxonomy::query()->where('slug', 'domaine-machine-learning')->firstOrFail();
        $reviewer = User::factory()->create();
        $reviewer->assignRole('comite');
        $reviewer->committeeDomains()->attach($statistics);
        $author = User::factory()->create();

        $this->submission($author, 'Proposition en machine learning', $machineLearning, now());
        $this->submission($author, 'Proposition en statistique', $statistics, now()->subDay());

        $response = $this->actingAs($reviewer)->get(route('committee.submissions.index'));

        $response->assertOk()
            ->assertSee('Votre domaine')
            ->assertSeeInOrder(['Proposition en statistique', 'Proposition en machine learning']);

        $this->get(route('committee.submissions.index', ['mon_domaine' => 1]))
            ->assertSee('Proposition en statistique')
            ->assertDontSee('Proposition en machine learning');
    }

    public function test_a_variant_inherits_the_domain_of_its_target_fiche(): void
    {
        Notification::fake();
        $fiche = Fiche::query()->where('slug', 'anova')->firstOrFail();
        $fiche->update(['status' => 'publie', 'reviewed_at' => now()]);
        $statistics = Taxonomy::query()->where('slug', 'domaine-statistique')->firstOrFail();
        $this->assertTrue($fiche->taxonomies()->whereKey($statistics->id)->exists());

        $this->actingAs(User::factory()->create())->post(route('contributions.store'), [
            'type' => 'variante',
            'target_fiche_id' => $fiche->id,
            'language' => 'R',
            'libraries' => 'stats',
            'code' => "modele <- aov(weight ~ group, data = PlantGrowth)\nsummary(modele)",
            'explanation' => 'Une variante plus courte de l’ANOVA, avec la fonction aov de R.',
            'privacy_confirmed' => '1',
        ])->assertRedirect();

        $this->assertSame($statistics->id, Soumission::query()->latest('id')->value('domain_taxonomy_id'));
    }

    public function test_admin_features_a_published_fiche_shown_on_member_home(): void
    {
        $admin = $this->admin();
        $this->markAsDraft('acm');
        $fiche = Fiche::query()->where('slug', 'afc')->firstOrFail();
        $fiche->update(['status' => 'publie', 'reviewed_at' => now()]);
        $draft = Fiche::query()->where('slug', 'acm')->firstOrFail();

        $this->actingAs($admin);
        Livewire::test(ListFiches::class)
            ->assertTableActionHidden('feature', $draft)
            ->callTableAction('feature', $fiche);

        $this->assertNotNull($fiche->fresh()->featured_at);
        $this->assertDatabaseHas('activity_logs', ['action' => 'fiche.mise_en_avant', 'subject_id' => $fiche->id]);

        $this->actingAs(User::factory()->create())
            ->get(route('member.home'))
            ->assertSee('À la une')
            ->assertSee($fiche->title);
    }

    public function test_editorial_decisions_and_report_closures_are_logged(): void
    {
        $reviewer = User::factory()->create();
        $reviewer->assignRole('comite');
        $this->markAsDraft('cah');
        $fiche = Fiche::query()->where('slug', 'cah')->firstOrFail();

        $this->actingAs($reviewer)->patch(route('committee.fiches.review', $fiche), [
            'decision' => 'valider',
            'reason' => 'Code exécuté et explications relues avant publication.',
            'checks' => ['code' => '1', 'pedagogy' => '1', 'limits' => '1', 'privacy' => '1'],
        ])->assertRedirect();

        $report = FicheReport::create([
            'fiche_id' => $fiche->id,
            'user_id' => User::factory()->create()->id,
            'kind' => 'peu_clair',
            'section' => 'principe',
            'message' => 'Le critère de Ward mériterait un exemple.',
            'status' => 'ouvert',
        ]);
        $this->patch(route('committee.reports.update', $report), [
            'status' => 'traite',
            'resolution_note' => 'Exemple ajouté dans le principe.',
        ]);

        $actions = ActivityLog::query()->where('actor_id', $reviewer->id)->pluck('action')->all();
        $this->assertContains('fiche.publier', $actions);
        $this->assertContains('signalement.traite', $actions);
    }

    public function test_administration_resources_are_reserved_to_admins(): void
    {
        $committee = User::factory()->create();
        $committee->assignRole('comite');

        foreach (['/admin/taxonomies', '/admin/fiches', '/admin/activity-logs', '/admin/fiche-reports'] as $url) {
            $this->actingAs($this->admin())->get($url)->assertOk();
            $this->actingAs($committee)->get($url)->assertForbidden();
        }
    }

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        return $admin;
    }

    private function submission(User $author, string $title, Taxonomy $domain, mixed $submittedAt): Soumission
    {
        return Soumission::query()->create([
            'author_id' => $author->id,
            'domain_taxonomy_id' => $domain->id,
            'type' => 'nouvelle',
            'title' => $title,
            'content' => ['summary' => 'Résumé', 'language' => 'Python', 'code' => 'print(1)'],
            'status' => Soumission::STATUS_PENDING,
            'privacy_confirmed_at' => now(),
            'submitted_at' => $submittedAt,
        ]);
    }
}
