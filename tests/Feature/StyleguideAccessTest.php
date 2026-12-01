<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StyleguideAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_styleguide_redirects_guests_to_login(): void
    {
        $this->get('/styleguide')->assertRedirect(route('login'));
    }

    public function test_styleguide_is_forbidden_to_approved_non_admin_members(): void
    {
        $member = User::factory()->create();
        $this->actingAs($member)->get('/styleguide')->assertForbidden();
    }

    public function test_styleguide_is_available_to_verified_approved_admins(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)->get('/styleguide')->assertOk();
    }
}
