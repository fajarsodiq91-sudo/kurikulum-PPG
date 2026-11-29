<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Generus;
use App\Models\Group;
use App\Models\Setting;
use App\Models\Teacher;
use App\Models\Village;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __invoke(): View|RedirectResponse
    {
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }

        return view('landing', [
            'stats' => [
                ['label' => 'Generus Aktif', 'value' => Generus::where('status', 'active')->count()],
                ['label' => 'Guru', 'value' => Teacher::where('status', 'active')->count()],
                ['label' => 'Kelompok', 'value' => Group::where('is_active', true)->count()],
                ['label' => 'Desa', 'value' => Village::where('is_active', true)->count()],
            ],
            'heroImage' => Setting::landingHeroImageUrl(),
            'announcements' => Announcement::onLanding()->latest('published_at')->take(3)->get(),
        ]);
    }
}
