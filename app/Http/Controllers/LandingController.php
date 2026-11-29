<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\DownloadFile;
use App\Models\Generus;
use App\Models\Group;
use App\Models\Setting;
use App\Models\Teacher;
use App\Models\Village;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }

        $calendarYear = $request->integer('tahun', now()->year);
        $calendarYear = min(max($calendarYear, now()->year - 5), now()->year + 5);

        return view('landing', [
            'stats' => [
                ['label' => 'Generus Aktif', 'value' => Generus::where('status', 'active')->count()],
                ['label' => 'Guru', 'value' => Teacher::where('status', 'active')->count()],
                ['label' => 'Kelompok', 'value' => Group::where('is_active', true)->count()],
                ['label' => 'Desa', 'value' => Village::where('is_active', true)->count()],
            ],
            'heroImage' => Setting::landingHeroImageUrl(),
            'announcements' => Announcement::onLanding()->latest('published_at')->take(8)->get(),
            'calendarYear' => $calendarYear,
            'calendarEvents' => Announcement::onLanding()
                ->whereYear('event_date', $calendarYear)
                ->orderBy('event_date')
                ->get()
                ->groupBy(fn (Announcement $event) => $event->event_date->toDateString()),
            'upcomingMonthEvents' => Announcement::onLanding()
                ->whereBetween('event_date', [now()->toDateString(), now()->endOfMonth()->toDateString()])
                ->orderBy('event_date')
                ->get(),
            'publicDownloads' => DownloadFile::onLanding()->orderBy('sort_order')->orderBy('title')->take(12)->get(),
            'contact' => Setting::landingContact(),
            'calendarMonths' => collect(range(1, 12))->map(fn (int $month) => Carbon::create($calendarYear, $month, 1)),
        ]);
    }
}
