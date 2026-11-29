<?php

namespace App\Http\Controllers;

use App\Models\ActivitySchedule;
use App\Models\Announcement;
use App\Models\DownloadFile;
use App\Models\Generus;
use App\Models\Group;
use App\Models\Setting;
use App\Models\Teacher;
use App\Models\Village;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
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
        $yearItems = $this->agendaItems(Carbon::create($calendarYear)->startOfYear(), Carbon::create($calendarYear)->endOfYear());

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
            'calendarEvents' => $this->agendaByDate($yearItems, $calendarYear),
            'calendarYearItems' => $yearItems,
            'upcomingMonthEvents' => $this->agendaItems(now()->startOfDay(), now()->endOfMonth()),
            'publicDownloads' => DownloadFile::onLanding()->orderBy('sort_order')->orderBy('title')->take(12)->get(),
            'contact' => Setting::landingContact(),
            'calendarMonths' => collect(range(1, 12))->map(fn (int $month) => Carbon::create($calendarYear, $month, 1)),
        ]);
    }

    /**
     * Public agenda between two dates: announcement events (one day) and public activity
     * schedules (possibly several days), sorted by start date.
     *
     * @return Collection<int, array{title: string, url: ?string, start: Carbon, end: Carbon}>
     */
    private function agendaItems(Carbon $from, Carbon $until): Collection
    {
        $events = Announcement::onLanding()
            ->whereBetween('event_date', [$from->toDateString(), $until->toDateString()])
            ->get()
            ->map(fn (Announcement $event) => [
                'title' => $event->title,
                'url' => $event->social_url,
                'start' => $event->event_date->copy()->startOfDay(),
                'end' => $event->event_date->copy()->startOfDay(),
            ]);

        $programs = ActivitySchedule::onLanding()
            ->where('scheduled_at', '<=', $until->copy()->endOfDay())
            ->where(fn (Builder $query) => $query
                ->where('end_at', '>=', $from->copy()->startOfDay())
                ->orWhere(fn (Builder $single) => $single->whereNull('end_at')->where('scheduled_at', '>=', $from->copy()->startOfDay())))
            ->get()
            ->map(fn (ActivitySchedule $program) => [
                'title' => $program->title,
                'url' => null,
                'start' => Carbon::parse($program->scheduled_at)->startOfDay(),
                'end' => Carbon::parse($program->end_at ?? $program->scheduled_at)->startOfDay(),
            ]);

        return $events->concat($programs)->sortBy(fn (array $item) => $item['start']->timestamp)->values();
    }

    /**
     * @param  Collection<int, array{title: string, url: ?string, start: Carbon, end: Carbon}>  $items
     * @return Collection<string, Collection<int, array{title: string, url: ?string, start: Carbon, end: Carbon}>>
     */
    private function agendaByDate(Collection $items, int $year): Collection
    {
        $byDate = collect();

        foreach ($items as $item) {
            $day = $item['start']->copy()->max(Carbon::create($year)->startOfYear())->copy();
            $lastDay = $item['end']->copy()->min(Carbon::create($year)->endOfYear()->startOfDay());

            for (; $day->lte($lastDay); $day->addDay()) {
                $byDate->put($day->toDateString(), $byDate->get($day->toDateString(), collect())->push($item));
            }
        }

        return $byDate;
    }
}
