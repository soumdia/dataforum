<?php

namespace Tests\Feature;

use App\Filament\Widgets\AccountsChart;
use App\Filament\Widgets\ActivityTrendChart;
use App\Filament\Widgets\ContributionsChart;
use App\Filament\Widgets\FichesPerCategoryChart;
use App\Filament\Widgets\LatestActivityTable;
use App\Filament\Widgets\PendingTasksOverview;
use App\Filament\Widgets\PlatformOverview;
use App\Filament\Widgets\TopFichesTable;
use App\Models\Fiche;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\DatabaseNotification;
use Livewire\Livewire;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_shows_indicators_and_charts(): void
    {
        User::factory()->pending()->create();
        $reviewer = User::factory()->create();
        $reviewer->assignRole('comite');

        $this->actingAs($this->admin())
            ->get('/admin')
            ->assertOk()
            ->assertSee('Tableau de bord');

        Livewire::test(PendingTasksOverview::class)
            ->assertSee('Inscriptions à valider')
            ->assertSee('Variantes à analyser')
            ->assertSee('Signalements d’erreur ouverts');

        Livewire::test(PlatformOverview::class)
            ->assertSee('Membres du comité')
            ->assertSee('Fiches publiées')
            ->assertSee((string) Fiche::query()->published()->count())
            ->assertSee('Catégories');

        foreach (['objectif', 'etape', 'outil', 'domaine'] as $filter) {
            Livewire::test(FichesPerCategoryChart::class)->set('filter', $filter)->assertOk();
        }
        foreach (['account_status', 'status', 'role'] as $filter) {
            Livewire::test(AccountsChart::class)->set('filter', $filter)->assertOk();
        }
        foreach (['soumissions', 'types', 'signalements'] as $filter) {
            Livewire::test(ContributionsChart::class)->set('filter', $filter)->assertOk();
        }
        Livewire::test(ActivityTrendChart::class)->set('filter', '26')->assertOk();
        Livewire::test(TopFichesTable::class)->assertOk()->assertSee('Consultations');
        Livewire::test(LatestActivityTable::class)->assertOk();
    }

    public function test_member_home_links_to_the_dashboard_for_admins_only(): void
    {
        $this->actingAs($this->admin())
            ->get(route('member.home'))
            ->assertOk()
            ->assertSee('href="'.url('/admin').'"', false)
            ->assertSee('Tableau de bord');

        $this->actingAs(User::factory()->create())
            ->get(route('member.home'))
            ->assertOk()
            ->assertDontSee('href="'.url('/admin').'"', false);
    }

    public function test_dashboard_is_reserved_to_admins(): void
    {
        $committee = User::factory()->create();
        $committee->assignRole('comite');

        $this->actingAs($committee)->get('/admin')->assertForbidden();
    }

    public function test_admins_are_notified_of_registrations_submissions_and_reports(): void
    {
        $admin = $this->admin();

        $this->post(route('register'), [
            'name' => 'Nouvelle Inscrite',
            'email' => 'nouvelle@example.test',
            'status' => 'etudiant',
            'organization' => 'Université test',
            'motivation' => 'Apprendre la data science avec des fiches vérifiées.',
            'password' => 'Mot-de-passe-solide-2026',
            'password_confirmation' => 'Mot-de-passe-solide-2026',
            'terms' => '1',
        ]);
        $this->assertDatabaseHas('users', ['email' => 'nouvelle@example.test']);
        auth()->logout();

        $fiche = Fiche::query()->where('slug', 'anova')->firstOrFail();
        $member = User::factory()->create();
        $this->actingAs($member)->post(route('contributions.store'), [
            'type' => 'variante',
            'target_fiche_id' => $fiche->id,
            'language' => 'R',
            'libraries' => 'stats',
            'code' => "modele <- aov(weight ~ group, data = PlantGrowth)\nsummary(modele)",
            'explanation' => 'Une variante plus courte de l’ANOVA, avec la fonction aov de R.',
            'privacy_confirmed' => '1',
        ])->assertRedirect();

        $this->post(route('fiches.reports.store', $fiche), [
            'kind' => 'erreur',
            'section' => 'code',
            'message' => 'La sortie affichée ne correspond pas au code.',
        ])->assertRedirect();

        $titles = DatabaseNotification::query()
            ->where('notifiable_id', $admin->id)
            ->get()
            ->filter(fn (DatabaseNotification $notification): bool => ($notification->data['format'] ?? null) === 'filament')
            ->map(fn (DatabaseNotification $notification): string => $notification->data['title'])
            ->all();

        $this->assertContains('Nouvelle demande d’inscription', $titles);
        $this->assertContains('Nouvelle variante à analyser', $titles);
        $this->assertContains('Erreur signalée sur une fiche', $titles);
    }

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        return $admin;
    }
}
