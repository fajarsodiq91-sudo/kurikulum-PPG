<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageHeaderTest extends TestCase
{
    use RefreshDatabase;

    public function test_header_buttons_are_shown_next_to_the_breadcrumb_without_the_duplicate_title(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@ppg.test')->firstOrFail();

        $this->actingAs($admin)->get(route('musyawaroh.index'))
            ->assertOk()
            ->assertSeeInOrder(['aria-label="Breadcrumb"', '+ Buat Musyawaroh'], false)
            ->assertDontSee('text-2xl font-bold tracking-tight text-slate-950">Daftar Musyawaroh</h2>', false);

        $this->actingAs($admin)->get(route('generus.index'))
            ->assertOk()
            ->assertSee('+ Tambah Generus')
            ->assertDontSee('text-2xl font-bold tracking-tight text-slate-950">Data Generus</h2>', false);
    }
}
