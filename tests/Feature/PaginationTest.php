<?php

namespace Tests\Feature;

use App\Models\DownloadFile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_list_shows_item_range_and_page_links_in_indonesian(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@ppg.test')->firstOrFail();

        foreach (range(1, 30) as $number) {
            DownloadFile::create(['title' => "File {$number}", 'file_url' => "https://example.org/{$number}", 'is_active' => true, 'sort_order' => $number]);
        }

        $this->actingAs($admin)->get(route('download-files.index'))
            ->assertOk()
            ->assertSeeInOrder(['Menampilkan', '1–25', 'dari', '30', 'data'])
            ->assertSee('aria-label="Ke halaman 2"', false)
            ->assertSee('Berikutnya');

        $this->actingAs($admin)->get(route('download-files.index', ['page' => 2]))
            ->assertOk()
            ->assertSeeInOrder(['Menampilkan', '26–30', 'dari', '30', 'data']);
    }

    public function test_single_page_list_shows_total_without_page_buttons(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@ppg.test')->firstOrFail();
        DownloadFile::create(['title' => 'File Tunggal', 'file_url' => 'https://example.org/1', 'is_active' => true, 'sort_order' => 1]);

        $this->actingAs($admin)->get(route('download-files.index'))
            ->assertOk()
            ->assertSeeInOrder(['Menampilkan', '1', 'data'])
            ->assertDontSee('Berikutnya');
    }
}
