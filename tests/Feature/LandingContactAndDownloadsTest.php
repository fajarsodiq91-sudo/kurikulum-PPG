<?php

namespace Tests\Feature;

use App\Models\DownloadFile;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingContactAndDownloadsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $this->seed();

        return User::where('email', 'admin@ppg.test')->firstOrFail();
    }

    public function test_only_active_files_marked_public_are_listed_on_the_landing_page(): void
    {
        DownloadFile::create(['title' => 'Brosur Publik', 'file_url' => 'https://example.org/brosur', 'is_active' => true, 'show_on_landing' => true]);
        DownloadFile::create(['title' => 'Dokumen Internal', 'file_url' => 'https://example.org/internal', 'is_active' => true, 'show_on_landing' => false]);
        DownloadFile::create(['title' => 'Publik Nonaktif', 'file_url' => 'https://example.org/off', 'is_active' => false, 'show_on_landing' => true]);

        $this->get('/')
            ->assertOk()
            ->assertSee('href="https://example.org/brosur"', false)
            ->assertDontSee('Dokumen Internal')
            ->assertDontSee('Publik Nonaktif');
    }

    public function test_download_file_flags_can_be_turned_off_from_the_form(): void
    {
        $admin = $this->admin();
        $file = DownloadFile::create(['title' => 'Brosur', 'file_url' => 'https://example.org/brosur', 'is_active' => true, 'show_on_landing' => true]);

        $this->actingAs($admin)
            ->put(route('download-files.update', $file), ['title' => 'Brosur', 'file_url' => 'https://example.org/brosur', 'is_active' => '0', 'show_on_landing' => '0'])
            ->assertRedirect(route('download-files.index'));

        $file->refresh();
        $this->assertFalse($file->is_active);
        $this->assertFalse($file->show_on_landing);
    }

    public function test_download_link_must_be_http(): void
    {
        $this->actingAs($this->admin())
            ->post(route('download-files.store'), ['title' => 'Jahat', 'file_url' => 'javascript:alert(1)', 'is_active' => '1'])
            ->assertSessionHasErrors('file_url');
    }

    public function test_admin_contact_settings_appear_on_the_landing_page(): void
    {
        $this->actingAs($this->admin())
            ->put(route('landing-settings.contact.update'), [
                'whatsapp' => '0812-3456 7890',
                'email' => 'admin@ppg.test',
                'address' => 'Jl. Contoh No. 1, Karawang',
                'hours' => 'Senin–Sabtu',
            ])
            ->assertRedirect(route('landing-settings.edit'));

        $this->assertSame('0812-3456 7890', Setting::landingContact()['whatsapp']);

        auth()->logout();
        $this->get('/')
            ->assertOk()
            ->assertSee('href="https://wa.me/6281234567890"', false)
            ->assertSee('href="mailto:admin@ppg.test"', false)
            ->assertSee('maps.google.com/maps?q='.urlencode('Jl. Contoh No. 1, Karawang'), false)
            ->assertSee('Senin–Sabtu');
    }

    public function test_landing_page_hides_contact_section_when_nothing_is_filled(): void
    {
        $this->get('/')->assertOk()->assertDontSee('id="kontak"', false)->assertDontSee('id="unduhan"', false);
    }

    public function test_invalid_whatsapp_number_is_rejected(): void
    {
        $this->actingAs($this->admin())
            ->put(route('landing-settings.contact.update'), ['whatsapp' => 'hubungi saya'])
            ->assertSessionHasErrors('whatsapp');
    }

    public function test_users_without_manage_users_permission_cannot_change_contact(): void
    {
        $this->actingAs(User::factory()->create())
            ->put(route('landing-settings.contact.update'), ['email' => 'x@y.test'])
            ->assertForbidden();
    }
}
