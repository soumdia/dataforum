<?php

namespace Tests\Feature;

use App\Models\Fiche;
use App\Models\ReadingHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberLibraryTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_add_and_remove_a_published_fiche_from_favorites(): void
    {
        $member = User::factory()->create();
        $fiche = $this->publishedFiche();

        $this->actingAs($member)
            ->patch(route('fiches.favorite', $fiche), ['favorited' => '1'])
            ->assertRedirect(route('fiches.show', $fiche));

        $this->assertDatabaseHas('favorite_fiches', [
            'user_id' => $member->id,
            'fiche_id' => $fiche->id,
        ]);

        $this->patch(route('fiches.favorite', $fiche), ['favorited' => '0'])
            ->assertRedirect(route('fiches.show', $fiche));

        $this->assertDatabaseMissing('favorite_fiches', [
            'user_id' => $member->id,
            'fiche_id' => $fiche->id,
        ]);
    }

    public function test_fiche_views_are_kept_in_the_member_account_and_can_be_cleared(): void
    {
        $member = User::factory()->create();
        $fiche = $this->publishedFiche();

        $this->actingAs($member)
            ->get(route('fiches.show', $fiche))
            ->assertOk();
        $this->get(route('fiches.show', $fiche))->assertOk();

        $this->assertDatabaseHas('reading_histories', [
            'user_id' => $member->id,
            'fiche_id' => $fiche->id,
            'views' => 2,
        ]);

        $this->get(route('member.home'))
            ->assertOk()
            ->assertSee('Mes fiches favorites')
            ->assertSee($fiche->title)
            ->assertSee('2 consultation(s)');

        $this->delete(route('account.reading-history.destroy'))
            ->assertRedirect(route('member.home'));

        $this->assertDatabaseCount('reading_histories', 0);
    }

    public function test_favorites_and_reading_history_are_private_per_member(): void
    {
        $member = User::factory()->create();
        $otherMember = User::factory()->create();
        $fiche = $this->publishedFiche();

        $this->actingAs($member)
            ->get(route('fiches.show', $fiche));
        $this->patch(route('fiches.favorite', $fiche), ['favorited' => '1']);

        // La fiche peut apparaître dans les fiches récentes (publiques pour les membres),
        // mais jamais dans les favoris ni l’historique d’un autre membre.
        $this->actingAs($otherMember)
            ->get(route('member.home'))
            ->assertOk()
            ->assertDontSee('consultation(s)')
            ->assertDontSee('>Retirer</button>', false);
        $this->assertFalse($otherMember->favoriteFiches()->whereKey($fiche->id)->exists());

        $this->assertSame(1, ReadingHistory::query()->where('user_id', $member->id)->count());
        $this->assertSame(0, ReadingHistory::query()->where('user_id', $otherMember->id)->count());
    }

    public function test_members_cannot_favorite_unpublished_fiches_or_record_admin_previews_as_reading(): void
    {
        $member = User::factory()->create();
        $this->markAsDraft('random-forest');
        $draft = Fiche::query()->where('slug', 'random-forest')->firstOrFail();

        $this->actingAs($member)
            ->patch(route('fiches.favorite', $draft), ['favorited' => '1'])
            ->assertNotFound();

        $admin = User::query()->where('email', 'admin@dataforum.test')->firstOrFail();
        $this->actingAs($admin)->get(route('fiches.show', $draft))->assertOk();

        $this->assertDatabaseCount('reading_histories', 0);
    }

    private function publishedFiche(): Fiche
    {
        $fiche = Fiche::query()->where('slug', 'random-forest')->firstOrFail();
        $fiche->update([
            'status' => 'publie',
            'reviewed_at' => now(),
        ]);

        return $fiche;
    }
}
