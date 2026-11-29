<?php

namespace Tests\Feature;

use App\Models\ActivitySchedule;
use App\Models\OrganizationUnit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityScheduleLandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_managers_can_create_a_public_schedule_and_toggle_it_back_to_internal(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@ppg.test')->firstOrFail();
        $unit = OrganizationUnit::create(['name' => 'Bidang Pendidikan', 'code' => 'BP', 'status' => 'active']);

        $this->actingAs($admin)->post(route('activity-schedules.store'), [
            'organization_unit_id' => $unit->id, 'title' => 'Kemah Generus', 'type' => 'training',
            'scheduled_at' => '2026-07-01T08:00', 'end_at' => '2026-07-03T12:00', 'status' => 'planned', 'show_on_landing' => '1',
        ])->assertRedirect(route('activity-schedules.index'));

        $schedule = ActivitySchedule::where('title', 'Kemah Generus')->firstOrFail();
        $this->assertTrue($schedule->show_on_landing);

        $this->actingAs($admin)->patch(route('activity-schedules.landing.toggle', $schedule))->assertRedirect();
        $this->assertFalse($schedule->fresh()->show_on_landing);
    }

    public function test_managers_can_edit_a_schedule(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@ppg.test')->firstOrFail();
        $unit = OrganizationUnit::create(['name' => 'Bidang Pendidikan', 'code' => 'BP', 'status' => 'active']);
        $schedule = ActivitySchedule::create(['organization_unit_id' => $unit->id, 'title' => 'Rapat Lama', 'type' => 'meeting', 'scheduled_at' => '2026-07-01 08:00:00', 'status' => 'planned']);

        $this->actingAs($admin)->put(route('activity-schedules.update', $schedule), [
            'organization_unit_id' => $unit->id, 'title' => 'Rapat Koordinasi', 'type' => 'meeting',
            'scheduled_at' => '2026-07-02T09:00', 'end_at' => '2026-07-02T11:00', 'location' => 'Aula', 'status' => 'confirmed', 'show_on_landing' => '0',
        ])->assertRedirect(route('activity-schedules.index'));

        $schedule->refresh();
        $this->assertSame('Rapat Koordinasi', $schedule->title);
        $this->assertSame('confirmed', $schedule->status);
        $this->assertSame('Aula', $schedule->location);
    }

    public function test_a_schedule_can_be_created_without_an_organization_unit(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@ppg.test')->firstOrFail();

        $this->actingAs($admin)->get(route('activity-schedules.index'))->assertOk()->assertDontSee('Unit Organisasi');

        $this->actingAs($admin)->post(route('activity-schedules.store'), [
            'title' => 'Munaqosah Serentak', 'type' => 'evaluation',
            'scheduled_at' => '2026-12-01T08:00', 'end_at' => '2026-12-05T12:00', 'status' => 'planned',
        ])->assertRedirect(route('activity-schedules.index'));

        $this->assertDatabaseHas('activity_schedules', ['title' => 'Munaqosah Serentak', 'organization_unit_id' => null]);
    }

    public function test_end_date_cannot_be_before_the_start_date(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@ppg.test')->firstOrFail();
        $unit = OrganizationUnit::create(['name' => 'Bidang Pendidikan', 'code' => 'BP', 'status' => 'active']);

        $this->actingAs($admin)->post(route('activity-schedules.store'), [
            'organization_unit_id' => $unit->id, 'title' => 'Salah Tanggal', 'type' => 'meeting',
            'scheduled_at' => '2026-07-05T09:00', 'end_at' => '2026-07-01T09:00', 'status' => 'planned',
        ])->assertSessionHasErrors('end_at');
    }

    public function test_a_schedule_without_executions_can_be_deleted_but_one_with_executions_is_kept(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@ppg.test')->firstOrFail();
        $unit = OrganizationUnit::create(['name' => 'Bidang Pendidikan', 'code' => 'BP', 'status' => 'active']);
        $free = ActivitySchedule::create(['organization_unit_id' => $unit->id, 'title' => 'Bebas', 'type' => 'meeting', 'scheduled_at' => '2026-07-01 08:00:00', 'status' => 'planned']);
        $used = ActivitySchedule::create(['organization_unit_id' => $unit->id, 'title' => 'Terpakai', 'type' => 'meeting', 'scheduled_at' => '2026-07-01 08:00:00', 'status' => 'completed']);
        $used->executions()->create(['actual_date' => '2026-07-01', 'status' => 'completed', 'outcome' => 'Terlaksana']);

        $this->actingAs($admin)->delete(route('activity-schedules.destroy', $free))->assertRedirect(route('activity-schedules.index'));
        $this->assertModelMissing($free);

        $this->actingAs($admin)->from(route('activity-schedules.index'))
            ->delete(route('activity-schedules.destroy', $used))
            ->assertRedirect(route('activity-schedules.index'))
            ->assertSessionHasErrors('activity_schedule');
        $this->assertModelExists($used);
    }

    public function test_users_without_manage_permission_cannot_edit_or_delete(): void
    {
        $unit = OrganizationUnit::create(['name' => 'Bidang Pendidikan', 'code' => 'BP', 'status' => 'active']);
        $schedule = ActivitySchedule::create(['organization_unit_id' => $unit->id, 'title' => 'Rapat', 'type' => 'meeting', 'scheduled_at' => '2026-07-01 08:00:00', 'status' => 'planned']);
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('activity-schedules.update', $schedule), ['title' => 'Diubah'])->assertForbidden();
        $this->actingAs($user)->delete(route('activity-schedules.destroy', $schedule))->assertForbidden();
        $this->assertSame('Rapat', $schedule->fresh()->title);
    }

    public function test_users_without_manage_permission_cannot_toggle_the_landing_flag(): void
    {
        $unit = OrganizationUnit::create(['name' => 'Bidang Pendidikan', 'code' => 'BP', 'status' => 'active']);
        $schedule = ActivitySchedule::create(['organization_unit_id' => $unit->id, 'title' => 'Rapat', 'type' => 'meeting', 'scheduled_at' => '2026-07-01 08:00:00', 'status' => 'planned']);

        $this->actingAs(User::factory()->create())
            ->patch(route('activity-schedules.landing.toggle', $schedule))
            ->assertForbidden();

        $this->assertFalse($schedule->fresh()->show_on_landing);
    }
}
