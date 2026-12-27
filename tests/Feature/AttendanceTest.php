<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $kapster;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->admin = User::where('username', 'admin')->firstOrFail();
        $this->kapster = User::where('username', 'kapster')->firstOrFail();
    }

    public function test_kapster_can_check_in_once_per_day(): void
    {
        $this->actingAs($this->kapster)->get('/my-attendance')->assertOk();

        $response = $this->actingAs($this->kapster)->post('/my-attendance/check-in');
        $response->assertRedirect(route('my-attendance.index'));
        $response->assertSessionHas('success');

        $attendance = Attendance::where('id_staff', $this->kapster->id_staff)->firstOrFail();
        $this->assertSame(now()->toDateString(), $attendance->attendance_date->toDateString());
        $this->assertNotNull($attendance->check_in);
        $this->assertNull($attendance->check_out);
        $this->assertSame(Attendance::STATUS_WORKING, $attendance->status);

        $second = $this->actingAs($this->kapster)->from('/my-attendance')->post('/my-attendance/check-in');
        $second->assertSessionHasErrors('attendance');
        $this->assertSame(1, Attendance::where('id_staff', $this->kapster->id_staff)->count());
    }

    public function test_check_out_requires_prior_check_in(): void
    {
        $response = $this->actingAs($this->kapster)->from('/my-attendance')->post('/my-attendance/check-out');

        $response->assertSessionHasErrors('attendance');
        $this->assertSame(0, Attendance::where('id_staff', $this->kapster->id_staff)->count());
    }

    public function test_kapster_can_check_out_after_check_in_and_only_once(): void
    {
        $this->actingAs($this->kapster)->post('/my-attendance/check-in');

        $response = $this->actingAs($this->kapster)->post('/my-attendance/check-out');
        $response->assertRedirect(route('my-attendance.index'));
        $response->assertSessionHas('success');

        $attendance = Attendance::where('id_staff', $this->kapster->id_staff)->firstOrFail();
        $this->assertNotNull($attendance->check_out);
        $this->assertSame(Attendance::STATUS_DONE, $attendance->status);
        $firstCheckOut = $attendance->check_out->toDateTimeString();

        $second = $this->actingAs($this->kapster)->from('/my-attendance')->post('/my-attendance/check-out');
        $second->assertSessionHasErrors('attendance');
        $this->assertSame($firstCheckOut, $attendance->fresh()->check_out->toDateTimeString());
    }

    public function test_my_attendance_history_only_contains_own_records(): void
    {
        $otherStaff = Staff::where('staff_name', 'Budi Santoso')->firstOrFail();

        $own = Attendance::create([
            'id_staff' => $this->kapster->id_staff,
            'attendance_date' => now()->subDay()->toDateString(),
            'check_in' => now()->subDay()->setTime(9, 0),
            'check_out' => now()->subDay()->setTime(17, 0),
            'status' => Attendance::STATUS_DONE,
        ]);

        Attendance::create([
            'id_staff' => $otherStaff->id_staff,
            'attendance_date' => now()->subDay()->toDateString(),
            'check_in' => now()->subDay()->setTime(9, 0),
            'check_out' => now()->subDay()->setTime(16, 0),
            'status' => Attendance::STATUS_DONE,
        ]);

        $response = $this->actingAs($this->kapster)->get('/my-attendance');
        $response->assertOk();

        $history = $response->viewData('history');
        $this->assertCount(1, $history->items());
        $this->assertSame($own->id_attendance, $history->items()[0]->id_attendance);

        $monthlySummary = $response->viewData('monthlySummary');
        $this->assertGreaterThanOrEqual(0, $monthlySummary['days']);
    }

    public function test_admin_can_monitor_attendance_of_all_staff(): void
    {
        $this->actingAs($this->kapster)->post('/my-attendance/check-in');
        $attendance = Attendance::firstOrFail();

        $this->actingAs($this->admin)->get('/attendance')
            ->assertOk()
            ->assertSee('Fajar Nugroho')
            ->assertSee('Budi Santoso');

        $this->actingAs($this->admin)->get('/attendance?date='.now()->toDateString())
            ->assertOk()
            ->assertSee('Fajar Nugroho');

        $this->actingAs($this->admin)->get('/attendance/history')
            ->assertOk()
            ->assertSee('Fajar Nugroho');

        $this->actingAs($this->admin)->get('/attendance/'.$attendance->id_attendance)
            ->assertOk()
            ->assertSee('Fajar Nugroho');
    }

    public function test_admin_dashboard_shows_today_attendance_summary(): void
    {
        $this->actingAs($this->kapster)->post('/my-attendance/check-in');

        $this->actingAs($this->admin)->get('/dashboard')
            ->assertOk()
            ->assertSee('Kehadiran Hari Ini')
            ->assertSee('Fajar Nugroho');
    }

    public function test_kapster_dashboard_renders_attendance_widget(): void
    {
        $this->actingAs($this->kapster)->get('/dashboard')
            ->assertOk()
            ->assertSee('Kehadiran Saya')
            ->assertSee('Check-in');
    }
}
