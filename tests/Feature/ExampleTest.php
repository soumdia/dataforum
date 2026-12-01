<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_homepage_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Trouvez le code.')
            ->assertSee('Comprenez chaque ligne.');
    }

    public function test_the_public_homepage_does_not_expose_members_only_fiche_content(): void
    {
        $this->get('/')
            ->assertDontSee('Random Forest')
            ->assertDontSee('n_estimators');
    }
}
