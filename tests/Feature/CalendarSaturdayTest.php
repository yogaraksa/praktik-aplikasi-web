<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Room;
use App\Models\ScheduleOverride;
use App\Models\Task;
use App\Models\User;
use App\Support\WeekCalendar;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Regresi: kolom tanggal tersimpan "Y-m-d 00:00:00", sehingga hari Sabtu dulu terlewat oleh whereBetween. */
class CalendarSaturdayTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_due_on_saturday_is_shown_in_week_calendar(): void
    {
        $this->seed();
        $user = User::where('email', 'mahasiswa@edusync.test')->firstOrFail();
        $monday = CarbonImmutable::parse('2027-03-01')->startOfWeek();   // Senin
        Task::create(['user_id' => $user->id, 'course_id' => Course::first()->id, 'title' => 'Tugas Sabtu', 'due_date' => $monday->addDays(5)->toDateString(), 'due_time' => '10:00']);
        Task::create(['user_id' => $user->id, 'course_id' => Course::first()->id, 'title' => 'Tugas Senin', 'due_date' => $monday->toDateString(), 'due_time' => '10:00']);

        $cal = WeekCalendar::build($monday, $user);

        $this->assertSame(['Tugas Senin', 'Tugas Sabtu'], $cal['tasks']->pluck('title')->all());
        $this->assertSame(['Tugas Sabtu'], $cal['days'][5]['tasks']->pluck('title')->all());
    }

    public function test_task_due_on_sunday_is_shown_in_week_calendar(): void
    {
        $this->seed();
        $user = User::where('email', 'mahasiswa@edusync.test')->firstOrFail();
        $monday = CarbonImmutable::parse('2027-03-01')->startOfWeek();
        Task::create(['user_id' => $user->id, 'course_id' => Course::first()->id, 'title' => 'Tugas Minggu', 'due_date' => $monday->addDays(6)->toDateString(), 'due_time' => '23:59']);

        $cal = WeekCalendar::build($monday, $user);

        $this->assertCount(7, $cal['days']);
        $this->assertSame(['Tugas Minggu'], $cal['days'][6]['tasks']->pluck('title')->all());
        $this->assertSame(['Tugas Minggu'], $cal['tasks']->pluck('title')->all());
    }

    public function test_calendar_page_renders_seven_days_and_sunday_task(): void
    {
        $this->seed();
        $user = User::where('email', 'mahasiswa@edusync.test')->firstOrFail();
        $monday = CarbonImmutable::now()->startOfWeek();
        Task::create(['user_id' => $user->id, 'course_id' => Course::first()->id, 'title' => 'Tugas Hari Minggu Demo', 'due_date' => $monday->addDays(6)->toDateString(), 'due_time' => '20:00']);

        $this->actingAs($user)->get('/calendar')->assertOk()->assertSee('Tugas Hari Minggu Demo')->assertSee('Min '.$monday->addDays(6)->day);
    }

    public function test_approved_override_on_saturday_is_shown_in_week_calendar(): void
    {
        $this->seed();
        $course = Course::first();
        $room = Room::where('is_available', true)->firstOrFail();
        $monday = CarbonImmutable::parse('2027-03-01')->startOfWeek();
        $original = $monday->addDays($course->weekday - 1);

        ScheduleOverride::create([
            'course_id' => $course->id, 'user_id' => User::where('email', 'pj@edusync.test')->firstOrFail()->id,
            'type' => 'rescheduled', 'status' => 'approved', 'original_date' => $original->toDateString(),
            'new_date' => $monday->addDays(5)->toDateString(), 'start_time' => '15:00', 'end_time' => '16:00',
            'room_id' => $room->id, 'reason' => 'uji sabtu',
        ]);

        $cal = WeekCalendar::build($monday);

        $this->assertContains('override', $cal['days'][5]['items']->pluck('kind')->all());
    }
}
