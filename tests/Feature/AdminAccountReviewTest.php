<?php

namespace Tests\Feature;

use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Models\User;
use App\Notifications\AccountStatusChanged;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class AdminAccountReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_approve_a_pending_account_and_send_an_email(): void
    {
        Notification::fake();

        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $pendingUser = User::factory()->pending()->create();

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertOk();

        Livewire::test(ListUsers::class)
            ->assertTableActionVisible('approve', $pendingUser)
            ->callTableAction('approve', $pendingUser);

        $this->assertSame('valide', $pendingUser->fresh()->account_status);
        $this->assertSame($admin->id, $pendingUser->fresh()->reviewed_by);
        Notification::assertSentTo($pendingUser, AccountStatusChanged::class);
    }

    public function test_non_admin_members_cannot_open_account_administration(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)
            ->get('/admin/users')
            ->assertForbidden();
    }

    public function test_admin_must_provide_a_reason_when_rejecting_an_account(): void
    {
        Notification::fake();

        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $pendingUser = User::factory()->pending()->create();

        Livewire::actingAs($admin)
            ->test(ListUsers::class)
            ->callTableAction('reject', $pendingUser, [
                'rejection_reason' => 'Veuillez préciser votre établissement.',
            ]);

        $this->assertSame('refuse', $pendingUser->fresh()->account_status);
        $this->assertSame('Veuillez préciser votre établissement.', $pendingUser->fresh()->rejection_reason);
        Notification::assertSentTo($pendingUser, AccountStatusChanged::class);
    }

    public function test_admin_can_assign_and_remove_committee_members(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $member = User::factory()->create();

        Livewire::actingAs($admin)
            ->test(ListUsers::class)
            ->callTableAction('toggleCommittee', $member);

        $this->assertTrue($member->fresh()->hasRole('comite'));

        Livewire::actingAs($admin)
            ->test(ListUsers::class)
            ->callTableAction('toggleCommittee', $member->fresh());

        $this->assertFalse($member->fresh()->hasRole('comite'));
    }
}
