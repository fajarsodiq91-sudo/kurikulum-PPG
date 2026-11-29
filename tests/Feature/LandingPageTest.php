<?php

namespace Tests\Feature;

use App\Models\ActivitySchedule;
use App\Models\Announcement;
use App\Models\Generus;
use App\Models\OrganizationUnit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_see_the_landing_page_with_active_generus_count(): void
    {
        Generus::create(['registration_number' => '26090001', 'full_name' => 'Murid Satu', 'status' => 'active']);
        Generus::create(['registration_number' => '26090002', 'full_name' => 'Murid Dua', 'status' => 'active']);
        Generus::create(['registration_number' => '26090003', 'full_name' => 'Murid Pindah', 'status' => 'pindah_sambung']);

        $this->get('/')
            ->assertOk()
            ->assertViewIs('landing')
            ->assertSee(route('login'))
            ->assertSee('data-count-to="2"', false);
    }

    public function test_landing_page_shows_only_published_announcements_marked_for_the_landing_page(): void
    {
        Announcement::create(['title' => 'Berita Publik', 'body' => 'Isi publik', 'template' => 'default', 'status' => 'published', 'show_on_landing' => true, 'published_at' => now()]);
        Announcement::create(['title' => 'Berita Internal', 'body' => 'Isi internal', 'template' => 'default', 'status' => 'published', 'show_on_landing' => false, 'published_at' => now()]);
        Announcement::create(['title' => 'Draft Publik', 'body' => 'Belum terbit', 'template' => 'default', 'status' => 'draft', 'show_on_landing' => true]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Berita &amp; Kegiatan', false)
            ->assertSee('Berita Publik')
            ->assertDontSee('Berita Internal')
            ->assertDontSee('Draft Publik');
    }

    public function test_landing_news_card_links_to_the_social_media_post(): void
    {
        Announcement::create([
            'title' => 'Video Pengajian',
            'body' => 'Rekaman pengajian akbar.',
            'template' => 'default',
            'status' => 'published',
            'show_on_landing' => true,
            'social_url' => 'https://youtu.be/dQw4w9WgXcQ',
            'published_at' => now(),
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('href="https://youtu.be/dQw4w9WgXcQ" target="_blank" rel="noopener noreferrer"', false)
            ->assertSee('https://img.youtube.com/vi/dQw4w9WgXcQ/hqdefault.jpg', false)
            ->assertSee('Lihat di YouTube');
    }

    public function test_landing_news_uses_the_carousel_only_from_four_announcements(): void
    {
        foreach (range(1, 3) as $number) {
            Announcement::create(['title' => "Berita {$number}", 'body' => 'Isi', 'template' => 'default', 'status' => 'published', 'show_on_landing' => true, 'published_at' => now()->subDays($number)]);
        }

        $this->get('/')->assertOk()->assertDontSee('aria-roledescription="carousel"', false);

        foreach (range(4, 10) as $number) {
            Announcement::create(['title' => "Berita {$number}", 'body' => 'Isi', 'template' => 'default', 'status' => 'published', 'show_on_landing' => true, 'published_at' => now()->subDays($number)]);
        }

        $this->get('/')
            ->assertOk()
            ->assertSee('aria-roledescription="carousel"', false)
            ->assertSee('Berita 8')
            ->assertDontSee('Berita 9');
    }

    public function test_education_calendar_marks_public_events_and_lists_this_months_upcoming_agenda(): void
    {
        $this->travelTo(now()->setDate(2026, 11, 10));
        $event = fn (string $title, string $date, bool $public = true) => Announcement::create([
            'title' => $title, 'body' => 'Isi', 'template' => 'default', 'status' => 'published',
            'show_on_landing' => $public, 'event_date' => $date, 'published_at' => now(),
        ]);
        $event('Pengajian Akbar', '2026-11-20');
        $event('Kemah Generus', '2026-03-14');
        $event('Kegiatan Lalu Bulan Ini', '2026-11-02');
        $event('Rapat Internal', '2026-11-25', public: false);
        $event('Acara Tahun Depan', '2027-01-05');

        $response = $this->get('/')->assertOk()
            ->assertSee('Kalender Pendidikan')
            ->assertSee('title="Pengajian Akbar"', false)
            ->assertSee('title="Kemah Generus"', false)
            ->assertDontSee('Rapat Internal')
            ->assertDontSee('title="Acara Tahun Depan"', false);

        $agenda = str($response->getContent())->between('Agenda Bulan Ini', 'Tahun sebelumnya');
        $this->assertStringContainsString('Pengajian Akbar', $agenda);
        $this->assertStringNotContainsString('Kegiatan Lalu Bulan Ini', $agenda);
        $this->assertStringNotContainsString('Kemah Generus', $agenda);

        $this->get('/?tahun=2027')->assertOk()
            ->assertSee('title="Acara Tahun Depan"', false)
            ->assertDontSee('title="Kemah Generus"', false);
    }

    public function test_public_activity_schedules_span_their_days_on_the_landing_calendar(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 2)->setTime(9, 0));
        $unit = OrganizationUnit::create(['name' => 'Bidang Pendidikan', 'code' => 'BP', 'status' => 'active']);
        $program = fn (string $title, string $start, ?string $end, bool $public) => ActivitySchedule::create([
            'organization_unit_id' => $unit->id, 'title' => $title, 'type' => 'evaluation', 'scheduled_at' => $start,
            'end_at' => $end, 'status' => 'planned', 'show_on_landing' => $public,
        ]);
        $program('Munaqosah Serentak', '2026-12-01 08:00:00', '2026-12-05 12:00:00', true);
        $program('Rapat Pengurus', '2026-12-10 19:00:00', null, false);

        $page = $this->get('/')->assertOk()->getContent();

        $this->assertSame(5, substr_count($page, 'title="Munaqosah Serentak"'));
        $this->assertStringNotContainsString('Rapat Pengurus', $page);

        $agenda = str($page)->between('Agenda Bulan Ini', 'Tahun sebelumnya');
        $this->assertStringContainsString('Munaqosah Serentak', $agenda);
        $this->assertStringContainsString('Sedang berlangsung', $agenda);
    }

    public function test_landing_page_hides_the_news_section_when_no_announcement_is_marked(): void
    {
        Announcement::create(['title' => 'Berita Internal', 'body' => 'Isi internal', 'template' => 'default', 'status' => 'published', 'published_at' => now()]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Berita &amp; Kegiatan', false)
            ->assertDontSee('Berita Internal');
    }

    public function test_landing_page_links_to_the_guide_and_the_google_sign_up_flow(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('href="'.route('tutorial').'"', false)
            ->assertSee('href="'.route('login.google').'"', false)
            ->assertSee('Daftar dengan Google');

        $this->get(route('tutorial'))->assertOk();
    }

    public function test_logging_out_returns_to_the_landing_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('logout'))
            ->assertRedirect(route('landing'));

        $this->assertGuest();
        $this->get(route('landing'))->assertOk()->assertViewIs('landing');
    }

    public function test_authenticated_users_are_redirected_to_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/')
            ->assertRedirect(route('dashboard'));
    }
}
