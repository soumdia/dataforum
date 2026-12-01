<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AccountAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_pending_member_with_profile_details(): void
    {
        Notification::fake();

        $response = $this->post(route('register.store'), [
            'name' => 'Camille Data',
            'email' => 'camille@example.test',
            'status' => 'etudiant',
            'organization' => 'Université Data',
            'motivation' => 'Je souhaite apprendre les méthodes de data science.',
            'password' => 'MotDePasse!234',
            'password_confirmation' => 'MotDePasse!234',
        ]);

        $user = User::where('email', 'camille@example.test')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertSame('en_attente', $user->account_status);
        $this->assertSame('etudiant', $user->status);
        $this->assertTrue($user->hasRole('membre'));
        Notification::assertSentTo($user, VerifyEmail::class);
        $response->assertRedirect(route('account.status'));
    }

    public function test_registration_rejects_an_invalid_member_status(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Camille Data',
            'email' => 'camille@example.test',
            'status' => 'admin',
            'organization' => 'Université Data',
            'motivation' => 'Je souhaite apprendre les méthodes de data science.',
            'password' => 'MotDePasse!234',
            'password_confirmation' => 'MotDePasse!234',
        ]);

        $response->assertSessionHasErrors('status');
        $this->assertDatabaseMissing('users', ['email' => 'camille@example.test']);
    }

    public function test_guests_are_redirected_to_login_before_member_content(): void
    {
        $this->get(route('member.home'))->assertRedirect(route('login'));
    }

    public function test_pending_accounts_are_redirected_to_their_status_page(): void
    {
        $user = User::factory()->pending()->create();

        $this->actingAs($user)
            ->get(route('member.home'))
            ->assertRedirect(route('account.status'));

        $this->get(route('account.status'))
            ->assertOk()
            ->assertSee('Votre compte est en attente de validation');
    }

    public function test_approved_unverified_accounts_must_verify_their_email(): void
    {
        $user = User::factory()->create(['email_verified_at' => null]);

        $this->actingAs($user)
            ->get(route('member.home'))
            ->assertRedirect(route('verification.notice'));
    }

    public function test_verified_approved_members_can_access_the_member_area(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('member.home'))
            ->assertOk()
            ->assertSee('Votre compte est validé');
    }

    public function test_suspended_accounts_cannot_access_member_content(): void
    {
        $user = User::factory()->create(['account_status' => 'suspendu']);

        $this->actingAs($user)
            ->get(route('member.home'))
            ->assertRedirect(route('account.status'));
    }

    public function test_pending_accounts_are_redirected_after_successful_login(): void
    {
        $user = User::factory()->pending()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('account.status'));
    }
}
