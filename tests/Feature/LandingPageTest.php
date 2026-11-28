<?php

namespace Tests\Feature;

use App\Models\Generus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_see_the_landing_page_with_active_generus_count(): void
    {
        Generus::create(['registration_number' => '26090001', 'full_name' => 'Murid Satu', 'status' => 'active']);
        Generus::create(['registration_number' => '26090002', 'full_name' => 'Murid Dua', 'status' => 'active']);
        Generus::create(['registration_number' => '26090003', 'full_name' => 'Murid Pindah', 'status' => 'pindah_sambung']);

        $this->get('/')
            ->assertOk()
            ->assertViewIs('landing')
            ->assertSee(route('login'))
            ->assertSee('data-count-to="2"', false);
    }

    public function test_authenticated_users_are_redirected_to_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/')
            ->assertRedirect(route('dashboard'));
    }
}
