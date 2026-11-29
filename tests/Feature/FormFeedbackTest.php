<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormFeedbackTest extends TestCase
{
    use RefreshDatabase;

    public function test_validation_errors_are_exposed_per_field_for_inline_messages(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@ppg.test')->firstOrFail();

        $this->actingAs($admin)
            ->from(route('download-files.index'))
            ->followingRedirects()
            ->post(route('download-files.store'), ['title' => '', 'file_url' => 'bukan-url', 'is_active' => '1'])
            ->assertOk()
            ->assertSee('<script type="application/json" id="validation-errors">', false)
            ->assertSee('"file_url":[', false)
            ->assertSee('"title":[', false);
    }

    public function test_pages_without_errors_do_not_include_the_error_payload(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@ppg.test')->firstOrFail();

        $this->actingAs($admin)->get(route('download-files.index'))
            ->assertOk()
            ->assertDontSee('id="validation-errors"', false);
    }
}
