<?php

namespace Tests\Feature;

use App\Models\Fiche;
use App\Models\Projet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjetsAndDatasetsTest extends TestCase
{
    use RefreshDatabase;

    public function test_projects_are_reserved_to_approved_members(): void
    {
        $projet = $this->projet();

        $this->get(route('projets.index'))->assertRedirect(route('login'));
        $this->get(route('projets.show', $projet))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->pending()->create())
            ->get(route('projets.index'))
            ->assertRedirect(route('account.status'));
    }

    public function test_member_reads_a_project_step_by_step_in_both_languages(): void
    {
        $projet = $this->projet();

        $this->actingAs(User::factory()->create())
            ->get(route('projets.index'))
            ->assertOk()
            ->assertSee($projet->title)
            ->assertSee('ventes_magasins.csv');

        $this->get(route('projets.show', $projet))
            ->assertOk()
            ->assertSee('Étape 1 sur 2')
            ->assertSee('Charger les ventes')
            ->assertSee('pd.read_csv(&quot;ventes_magasins.csv&quot;', false)
            ->assertSee('read.csv2(&quot;ventes_magasins.csv&quot;)', false)
            ->assertSee('(180, 6)')
            ->assertSee('Télécharger le CSV')
            ->assertSee(route('fiches.show', 'premier-contact-dataset'), false)
            ->assertSee('Conclusion');
    }

    public function test_full_script_can_be_downloaded(): void
    {
        $projet = $this->projet();
        $this->actingAs(User::factory()->create());

        $python = $this->get(route('projets.script', [$projet, 'python']));
        $python->assertOk()->assertHeader('content-disposition', 'attachment; filename="'.$projet->slug.'.py"');
        $this->assertStringContainsString('# ==== Étape 1 : Charger les ventes ====', $python->getContent());
        $this->assertStringContainsString('print(ventes.shape)', $python->getContent());

        $this->get(route('projets.script', [$projet, 'r']))->assertOk()->assertSee('print(dim(ventes))', false);
        $this->get(route('projets.script', [$projet, 'java']))->assertNotFound();
    }

    public function test_dataset_page_lists_downloadable_files(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('datasets.index'))
            ->assertOk()
            ->assertSee('Iris')
            ->assertSee('ventes_magasins.csv')
            ->assertSee(asset('datasets/titanic.csv'), false);
    }

    public function test_fiche_shows_its_csv_and_the_figure_produced_by_its_code(): void
    {
        $fiche = Fiche::query()->where('slug', 'random-forest')->firstOrFail();
        $variant = $fiche->variants()->where('language', 'python')->firstOrFail();
        $variant->update([
            'code' => "import pandas as pd\niris = pd.read_csv(\"iris.csv\")\nprint(iris.shape)",
            'figure_path' => 'favicon-32.png',
            'figure_alt' => 'Graphique de test',
        ]);

        $this->actingAs(User::factory()->create(['preferred_language' => 'python']))
            ->get(route('fiches.show', $fiche))
            ->assertOk()
            ->assertSee('Ce code lit le fichier')
            ->assertSee(asset('datasets/iris.csv'), false)
            ->assertSee('alt="Graphique de test"', false);
    }

    private function projet(): Projet
    {
        $projet = Projet::query()->create([
            'slug' => 'projet-de-test',
            'title' => 'Analyser les ventes de trois magasins',
            'summary' => 'Un petit projet de test.',
            'context' => 'Contexte de test.',
            'objective' => 'Objectif de test.',
            'dataset' => 'ventes_magasins.csv',
            'problem_type' => 'statistique',
            'level' => 'debutant',
            'duration_minutes' => 20,
            'skills' => ['Charger un CSV'],
            'conclusion' => 'Conclusion de test.',
            'next_steps' => ['Aller plus loin'],
            'tested_versions' => ['python' => ['Python 3.13.5'], 'r' => ['R 4.5.2']],
        ]);

        $projet->etapes()->create([
            'position' => 1,
            'title' => 'Charger les ventes',
            'goal' => 'Lire le fichier.',
            'interpretation' => 'Le fichier compte 180 lignes.',
            'python_code' => "import pandas as pd\nventes = pd.read_csv(\"ventes_magasins.csv\", sep=\";\", decimal=\",\")\nprint(ventes.shape)",
            'python_output' => '(180, 6)',
            'r_code' => "ventes <- read.csv2(\"ventes_magasins.csv\")\nprint(dim(ventes))",
            'r_output' => '[1] 180   6',
            'fiche_slugs' => ['premier-contact-dataset'],
        ]);
        $projet->etapes()->create([
            'position' => 2,
            'title' => 'Résumer',
            'goal' => 'Résumer.',
            'interpretation' => 'Résumé.',
            'python_code' => 'print(ventes.describe())',
            'r_code' => 'print(summary(ventes))',
        ]);

        return $projet;
    }
}
