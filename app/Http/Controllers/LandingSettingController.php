<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LandingSettingController extends Controller
{
    public function edit(): View
    {
        return view('landing-settings.edit', [
            'heroImageUrl' => Setting::landingHeroImageUrl(),
            'contact' => Setting::landingContact(),
        ]);
    }

    public function updateContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'whatsapp' => ['nullable', 'string', 'regex:/^\+?[0-9 \-]{8,20}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'hours' => ['nullable', 'string', 'max:200'],
        ], [
            'whatsapp.regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, tanda hubung, dan awalan +.',
        ]);

        foreach (Setting::LANDING_CONTACT_KEYS as $field => $key) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $validated[$field] ?? null, 'group_name' => 'landing', 'description' => 'Kontak landing page: '.$field],
            );
        }

        return redirect()->route('landing-settings.edit')->with('success', 'Kontak & lokasi landing page berhasil diperbarui.');
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hero_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $oldPath = Setting::valueOf(Setting::LANDING_HERO_IMAGE_KEY);
        $newPath = $validated['hero_image']->store(Setting::LANDING_IMAGE_DIRECTORY, 'public');

        Setting::updateOrCreate(
            ['key' => Setting::LANDING_HERO_IMAGE_KEY],
            ['value' => $newPath, 'group_name' => 'landing', 'description' => 'Foto latar bagian atas landing page'],
        );

        if ($oldPath !== null) {
            Storage::disk('public')->delete($oldPath);
        }

        return redirect()->route('landing-settings.edit')->with('success', 'Foto landing page berhasil diperbarui.');
    }

    public function destroy(): RedirectResponse
    {
        $setting = Setting::where('key', Setting::LANDING_HERO_IMAGE_KEY)->first();

        if ($setting?->value !== null) {
            Storage::disk('public')->delete($setting->value);
            $setting->update(['value' => null]);
        }

        return redirect()->route('landing-settings.edit')->with('success', 'Foto landing page berhasil dihapus.');
    }
}
