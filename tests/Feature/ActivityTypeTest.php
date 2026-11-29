<?php

namespace Tests\Feature;

use App\Models\ActivitySchedule;
use App\Models\ActivityType;
use App\Models\User;
use App\Support\Sheets\ActivityScheduleSheet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityTypeTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $this->seed();

        return User::where('email', 'admin@ppg.test')->firstOrFail();
    }

    public function test_default_types_exist_and_a_new_type_becomes_selectable_on_jadwal_program(): void
    {
        $admin = $this->admin();
        $this->assertSame(['meeting', 'training', 'monitoring', 'evaluation'], ActivityType::query()->ordered()->pluck('code')->all());

        $this->actingAs($admin)->post(route('master-data.activity-types.store'), ['name' => 'Munaqosah Serentak', 'sort_order' => 5])
            ->assertRedirect(route('master-data.activity-types.index'));
        $this->assertDatabaseHas('activity_types', ['code' => 'munaqosah_serentak', 'name' => 'Munaqosah Serentak', 'is_active' => true]);

        $this->actingAs($admin)->get(route('activity-schedules.index'))
            ->assertOk()
            ->assertSee('<option value="munaqosah_serentak" >Munaqosah Serentak</option>', false);

        $this->actingAs($admin)->post(route('activity-schedules.store'), [
            'title' => 'Munaqosah Desember', 'type' => 'munaqosah_serentak', 'scheduled_at' => '2026-12-01T08:00', 'status' => 'planned',
        ])->assertRedirect(route('activity-schedules.index'));
        $this->assertDatabaseHas('activity_schedules', ['title' => 'Munaqosah Desember', 'type' => 'munaqosah_serentak']);
    }

    public function test_inactive_types_cannot_be_chosen_for_new_schedules_but_existing_ones_stay_editable(): void
    {
        $admin = $this->admin();
        $monitoring = ActivityType::where('code', 'monitoring')->firstOrFail();
        $schedule = ActivitySchedule::create(['title' => 'Monitoring KBM', 'type' => 'monitoring', 'scheduled_at' => '2026-07-01 08:00:00', 'status' => 'planned']);

        $this->actingAs($admin)->put(route('master-data.activity-types.update', $monitoring), ['name' => 'Monitoring', 'sort_order' => 3, 'is_active' => '0']);
        $this->assertFalse($monitoring->fresh()->is_active);

        $this->actingAs($admin)->post(route('activity-schedules.store'), [
            'title' => 'Baru', 'type' => 'monitoring', 'scheduled_at' => '2026-07-02T08:00', 'status' => 'planned',
        ])->assertSessionHasErrors('type');

        $this->actingAs($admin)->put(route('activity-schedules.update', $schedule), [
            'title' => 'Monitoring KBM Desa', 'type' => 'monitoring', 'scheduled_at' => '2026-07-01T08:00', 'status' => 'confirmed',
        ])->assertSessionHasNoErrors();
        $this->assertSame('Monitoring KBM Desa', $schedule->fresh()->title);
    }

    public function test_a_type_in_use_cannot_be_deleted_but_an_unused_one_can(): void
    {
        $admin = $this->admin();
        ActivitySchedule::create(['title' => 'Rapat', 'type' => 'meeting', 'scheduled_at' => '2026-07-01 08:00:00', 'status' => 'planned']);
        $meeting = ActivityType::where('code', 'meeting')->firstOrFail();
        $evaluation = ActivityType::where('code', 'evaluation')->firstOrFail();

        $this->actingAs($admin)->delete(route('master-data.activity-types.destroy', $meeting))->assertSessionHasErrors('delete');
        $this->assertModelExists($meeting);

        $this->actingAs($admin)->delete(route('master-data.activity-types.destroy', $evaluation))->assertSessionHasNoErrors();
        $this->assertModelMissing($evaluation);
    }

    public function test_renaming_a_type_relabels_schedules_in_the_calendar_popup(): void
    {
        $admin = $this->admin();
        $this->travelTo(now()->setDate(2026, 11, 10));
        ActivitySchedule::create(['title' => 'Pembekalan Guru', 'type' => 'training', 'scheduled_at' => '2026-11-15 08:00:00', 'status' => 'planned']);
        ActivityType::where('code', 'training')->update(['name' => 'Pembinaan Guru']);

        $this->actingAs($admin)->get('/dashboard?month=2026-11&date=2026-11-15')
            ->assertOk()
            ->assertSee('Pembinaan Guru');
    }

    public function test_excel_import_accepts_a_type_name_and_stores_its_code(): void
    {
        $this->assertNull((new ActivityScheduleSheet)->importRow([
            'organization_unit_code' => null, 'title' => 'Kemah', 'type' => 'pelatihan', 'scheduled_at' => '2026-07-01',
            'end_at' => null, 'location' => null, 'status' => 'planned', 'notes' => null,
        ]));

        $this->assertDatabaseHas('activity_schedules', ['title' => 'Kemah', 'type' => 'training']);
    }

    public function test_viewers_cannot_manage_types(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('master-data.activity-types.store'), ['name' => 'Lomba', 'sort_order' => 9])
            ->assertForbidden();
    }
}
