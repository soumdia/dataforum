<?php

namespace Tests\Feature;

use App\Models\Parcours;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ParcoursTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_answer_the_guide_and_persist_step_progress(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)
            ->get(route('parcours.index'))
            ->assertOk()
            ->assertSee('Prédire une catégorie')
            ->assertSee('Prédire une valeur')
            ->assertSee('Découvrir des groupes')
            ->assertSee('Repérer des observations atypiques');

        $this->post(route('parcours.store'), [
            'problem_type' => 'classification',
            'labels_known' => 'oui',
            'priority' => 'f1_macro',
        ])->assertRedirect(route('parcours.show', 'classification'));

        $parcours = Parcours::query()->where('problem_type', 'classification')->firstOrFail();
        $progression = $member->parcoursProgressions()->where('parcours_id', $parcours->id)->firstOrFail();
        $step = $parcours->steps()->firstOrFail();

        $this->get(route('parcours.show', $parcours->slug))
            ->assertOk()
            ->assertSee('F1 macro')
            ->assertSee($step->title);

        $this->patch(route('parcours.steps.update', [$parcours->slug, $step->id]), [
            'completed' => '1',
        ])->assertRedirect(route('parcours.show', $parcours->slug));

        $this->assertDatabaseHas('parcours_progression_etape', [
            'parcours_progression_id' => $progression->id,
            'parcours_etape_id' => $step->id,
        ]);
        $this->assertNotNull(DB::table('parcours_progression_etape')
            ->where('parcours_progression_id', $progression->id)
            ->where('parcours_etape_id', $step->id)
            ->value('completed_at'));
        $this->assertNull($progression->fresh()->completed_at);

        foreach ($parcours->steps()->where('id', '!=', $step->id)->get() as $remainingStep) {
            $this->patch(route('parcours.steps.update', [$parcours->slug, $remainingStep->id]), [
                'completed' => '1',
            ])->assertRedirect(route('parcours.show', $parcours->slug));
        }

        $this->assertNotNull($progression->fresh()->completed_at);

        $this->patch(route('parcours.steps.update', [$parcours->slug, $step->id]), [
            'completed' => '0',
        ])->assertRedirect(route('parcours.show', $parcours->slug));
        $this->assertNull($progression->fresh()->completed_at);
    }

    public function test_each_problem_type_returns_its_own_models_and_metrics(): void
    {
        $member = User::factory()->create();
        $scenarios = [
            ['regression', 'oui', 'rmse', 'RMSE'],
            ['clustering', 'non', 'silhouette', 'Silhouette'],
            ['anomaly', 'inconnu', 'top_k', 'Précision dans les K premières alertes'],
        ];

        foreach ($scenarios as [$problemType, $labelsKnown, $priority, $metric]) {
            $this->actingAs($member)
                ->post(route('parcours.store'), [
                    'problem_type' => $problemType,
                    'labels_known' => $labelsKnown,
                    'priority' => $priority,
                ])
                ->assertRedirect();

            $parcours = Parcours::query()->where('problem_type', $problemType)->firstOrFail();

            $this->get(route('parcours.show', $parcours->slug))
                ->assertOk()
                ->assertSee($parcours->title)
                ->assertSee($metric);
        }
    }

    public function test_guide_rejects_an_evaluation_priority_for_another_problem_type(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)
            ->from(route('parcours.index'))
            ->post(route('parcours.store'), [
                'problem_type' => 'classification',
                'labels_known' => 'oui',
                'priority' => 'rmse',
            ])
            ->assertRedirect(route('parcours.index'))
            ->assertSessionHasErrors('priority');

        $this->assertDatabaseCount('parcours_progressions', 0);
    }

    public function test_guide_is_limited_to_approved_members_and_progress_is_private(): void
    {
        $this->get(route('parcours.index'))->assertRedirect(route('login'));

        $pending = User::factory()->pending()->create();
        $this->actingAs($pending)
            ->get(route('parcours.index'))
            ->assertRedirect(route('account.status'));

        $owner = User::factory()->create();
        $parcours = Parcours::query()->where('problem_type', 'clustering')->firstOrFail();
        $owner->parcoursProgressions()->create([
            'parcours_id' => $parcours->id,
            'answers' => [
                'problem_type' => 'clustering',
                'labels_known' => 'non',
                'priority' => 'silhouette',
            ],
        ]);
        $step = $parcours->steps()->firstOrFail();

        $otherMember = User::factory()->create();
        $this->actingAs($otherMember)
            ->get(route('parcours.show', $parcours->slug))
            ->assertRedirect(route('parcours.index'));

        $this->patch(route('parcours.steps.update', [$parcours->slug, $step->id]), [
            'completed' => '1',
        ])->assertNotFound();
    }
}
