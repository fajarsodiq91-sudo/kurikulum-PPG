<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LandingSettingTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $this->seed();

        return User::where('email', 'admin@ppg.test')->firstOrFail();
    }

    private function fakeImage(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg=='));
    }

    public function test_admin_can_replace_the_hero_image_and_the_old_file_is_deleted(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put(route('landing-settings.update'), ['hero_image' => $this->fakeImage('lama.png')])
            ->assertRedirect(route('landing-settings.edit'));
        $oldPath = Setting::valueOf(Setting::LANDING_HERO_IMAGE_KEY);

        $this->actingAs($admin)
            ->put(route('landing-settings.update'), ['hero_image' => $this->fakeImage('baru.png')]);
        $newPath = Setting::valueOf(Setting::LANDING_HERO_IMAGE_KEY);

        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($newPath);

        $this->actingAs($admin)
            ->get(route('landing-settings.edit'))
            ->assertOk()
            ->assertSee('storage/'.$newPath);

        auth()->logout();
        $this->get('/')->assertSee('storage/'.$newPath);
        $this->get('/login')->assertOk()->assertSee('storage/'.$newPath);
    }

    public function test_admin_can_remove_the_hero_image(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put(route('landing-settings.update'), ['hero_image' => $this->fakeImage('foto.png')]);
        $path = Setting::valueOf(Setting::LANDING_HERO_IMAGE_KEY);

        $this->actingAs($admin)
            ->delete(route('landing-settings.destroy'))
            ->assertRedirect(route('landing-settings.edit'));

        Storage::disk('public')->assertMissing($path);
        $this->assertNull(Setting::valueOf(Setting::LANDING_HERO_IMAGE_KEY));
    }

    public function test_non_image_upload_is_rejected(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())
            ->put(route('landing-settings.update'), ['hero_image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf')])
            ->assertSessionHasErrors('hero_image');

        $this->assertNull(Setting::valueOf(Setting::LANDING_HERO_IMAGE_KEY));
    }

    public function test_users_without_manage_users_permission_cannot_change_the_hero_image(): void
    {
        $this->actingAs(User::factory()->create())
            ->put(route('landing-settings.update'), ['hero_image' => $this->fakeImage('foto.png')])
            ->assertForbidden();
    }
}
