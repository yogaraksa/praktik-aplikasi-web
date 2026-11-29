<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Room;
use App\Models\ScheduleOverride;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalendarTest extends TestCase
{
    use RefreshDatabase;

    private function room(string $name): int
    {
        return Room::firstOrCreate(['name' => $name], ['capacity' => 40])->id;
    }

    protected function setUp(): void
    {
        parent::setUp();
        // Sejak Pertemuan 6 semua fitur wajib login: uji sebagai PJ Kelas (boleh semuanya).
        $this->actingAs(User::factory()->create(['role' => 'pj_kelas']));
        Carbon::setTestNow('2026-10-07 08:00:00');   // Rabu, pekan 5-10 Okt
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_empty_database_shows_empty_state(): void
    {
        $this->get('/calendar')->assertOk()->assertSee('Belum ada jadwal untuk pekan ini');
    }

    public function test_regular_courses_come_from_database(): void
    {
        Course::create(['name' => 'Keamanan Siber', 'weekday' => 4, 'start_time' => '10:00', 'end_time' => '11:40', 'room_id' => $this->room('R.301'), 'student_count' => 30]);

        $html = $this->get('/calendar')->assertOk()->assertSee('Keamanan Siber')->assertSee('R.301')->getContent();
        $this->assertSame(0, substr_count($html, 'card card--pengganti'));
    }

    public function test_same_day_override_shows_badge_old_info_and_empty_old_slot(): void
    {
        $c = Course::create(['name' => 'Jaringan Komputer', 'weekday' => 3, 'start_time' => '09:40', 'end_time' => '11:20', 'room_id' => $this->room('R.204'), 'student_count' => 30]);
        ScheduleOverride::create(['course_id' => $c->id, 'type' => 'rescheduled', 'original_date' => '2026-10-07', 'new_date' => '2026-10-07',
            'start_time' => '13:00', 'end_time' => '14:40', 'room_id' => $this->room('Lab 3'), 'reason' => 'Dosen dinas luar']);

        $this->get('/calendar')->assertOk()->assertSee('⇄ PENGGANTI')->assertSee('Lab 3')->assertSee('semula Rab 7 Okt 09:40 · R.204')->assertSee('slot semula (kosong)');
    }

    public function test_override_to_another_day_vacates_old_slot_and_shows_on_new_day(): void
    {
        $c = Course::create(['name' => 'Jaringan Komputer', 'weekday' => 3, 'start_time' => '09:40', 'end_time' => '11:20', 'room_id' => $this->room('R.204'), 'student_count' => 30]);
        ScheduleOverride::create(['course_id' => $c->id, 'type' => 'rescheduled', 'original_date' => '2026-10-07', 'new_date' => '2026-10-09',
            'start_time' => '13:00', 'end_time' => '14:40', 'room_id' => $this->room('Lab 3'), 'reason' => 'x']);

        $html = $this->get('/calendar')->assertOk()->assertSee('slot semula (kosong)')->getContent();
        $this->assertSame(1, substr_count($html, 'card card--pengganti'));
    }

    public function test_override_only_affects_its_own_date_not_other_weeks(): void
    {
        $c = Course::create(['name' => 'Jaringan Komputer', 'weekday' => 3, 'start_time' => '09:40', 'end_time' => '11:20', 'room_id' => $this->room('R.204'), 'student_count' => 30]);
        ScheduleOverride::create(['course_id' => $c->id, 'type' => 'rescheduled', 'original_date' => '2026-10-07', 'new_date' => '2026-10-08',
            'start_time' => '13:00', 'end_time' => '14:40', 'room_id' => $this->room('Lab 3'), 'reason' => 'x']);

        $html = $this->get('/calendar?week=2026-10-14')->assertOk()->assertSee('Jaringan Komputer')->assertDontSee('slot semula (kosong)')->getContent();
        $this->assertSame(0, substr_count($html, 'card card--pengganti'));
    }

    public function test_cancelled_class_is_marked(): void
    {
        $c = Course::create(['name' => 'Probabilitas dan Statistika', 'weekday' => 5, 'start_time' => '08:00', 'end_time' => '09:40', 'room_id' => $this->room('R.210'), 'student_count' => 30]);
        ScheduleOverride::create(['course_id' => $c->id, 'type' => 'cancelled', 'original_date' => '2026-10-09', 'reason' => 'Dosen sakit']);

        $this->get('/calendar')->assertOk()->assertSee('✕ DITIADAKAN')->assertSee('Dosen sakit');
    }

    public function test_tasks_of_the_week_are_listed_with_status(): void
    {
        $c = Course::create(['name' => 'Komputasi Awan', 'weekday' => 2, 'start_time' => '13:00', 'end_time' => '14:40', 'room_id' => $this->room('R.105'), 'student_count' => 30]);
        Task::create(['user_id' => auth()->id(), 'course_id' => $c->id, 'title' => 'Kuis Awan', 'due_date' => '2026-10-06', 'due_time' => '10:00', 'is_done' => true]);
        Task::create(['user_id' => auth()->id(), 'course_id' => $c->id, 'title' => 'Tugas Besar', 'due_date' => '2026-10-20', 'due_time' => '10:00']);

        $this->get('/calendar')->assertOk()->assertSee('Kuis Awan')->assertSee('1 tugas · 1 selesai')->assertDontSee('Tugas Besar');
    }

    public function test_root_redirects_to_calendar(): void
    {
        $this->get('/')->assertRedirect('/calendar');
    }
}
