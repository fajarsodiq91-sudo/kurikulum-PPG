<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmptyStateTest extends TestCase
{
    use RefreshDatabase;

    public function test_empty_list_offers_the_add_action_to_managers(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@ppg.test')->firstOrFail();

        $this->actingAs($admin)->get(route('download-files.index'))
            ->assertOk()
            ->assertSee('Belum ada file unduhan.')
            ->assertSee('data-click-target="open-create-download-file"', false)
            ->assertDontSee('Tidak ada data yang cocok');
    }

    public function test_empty_filtered_list_explains_no_match_and_offers_a_filter_reset(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@ppg.test')->firstOrFail();

        $this->actingAs($admin)->get(route('download-files.index', ['q' => 'tidak-ada-yang-cocok']))
            ->assertOk()
            ->assertSee('Tidak ada data yang cocok')
            ->assertSee('href="'.route('download-files.index').'"', false)
            ->assertDontSee('Belum ada file unduhan.');
    }
}
