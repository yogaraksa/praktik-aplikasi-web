<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Room;
use App\Models\ScheduleOverride;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleOverrideTest extends TestCase
{
    use RefreshDatabase;

    private Course $jarkom;   // Rabu 09:40-11:20 R.204

    private Course $awan;     // Rabu 15:00-16:40 R.105

    private Room $lab3;

    private Room $lab4;

    private Room $r204;

    private Room $r105;

    protected function setUp(): void
    {
        parent::setUp();
        // Sejak Pertemuan 6 semua fitur wajib login: uji sebagai PJ Kelas (boleh semuanya).
        $this->actingAs(User::factory()->create(['role' => 'pj_kelas']));
        Carbon::setTestNow('2026-10-07 08:00:00');   // Rabu
        $this->r204 = Room::create(['name' => 'R.204', 'capacity' => 40]);
        $this->r105 = Room::create(['name' => 'R.105', 'capacity' => 40]);
        $this->lab3 = Room::create(['name' => 'Lab 3', 'capacity' => 36]);
        $this->lab4 = Room::create(['name' => 'Lab 4', 'capacity' => 36]);
        $this->jarkom = Course::create(['name' => 'Jaringan Komputer', 'weekday' => 3, 'start_time' => '09:40', 'end_time' => '11:20', 'room_id' => $this->r204->id, 'student_count' => 32]);
        $this->awan = Course::create(['name' => 'Komputasi Awan', 'weekday' => 3, 'start_time' => '15:00', 'end_time' => '16:40', 'room_id' => $this->r105->id, 'student_count' => 32]);
        // jadwal pengganti yang sudah ada: Kamis 15 Okt, Lab 3, 13:00-14:40 (Jaringan Komputer menggantikan Rabu 14 Okt)
        ScheduleOverride::create(['course_id' => $this->jarkom->id, 'type' => 'rescheduled', 'original_date' => '2026-10-14', 'new_date' => '2026-10-15',
            'start_time' => '13:00', 'end_time' => '14:40', 'room_id' => $this->lab3->id, 'reason' => 'Dosen dinas luar']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function payload(array $over = []): array
    {
        return array_merge(['course_id' => $this->awan->id, 'type' => 'rescheduled', 'original_date' => '2026-10-21', 'new_date' => '2026-10-15',
            'start_time' => '14:40', 'end_time' => '16:00', 'room_id' => $this->lab3->id, 'reason' => 'Rapat dosen'], $over);
    }

    public function test_valid_override_is_saved_and_appears_in_list_with_course_name(): void
    {
        $this->post('/overrides', $this->payload())->assertRedirect('/overrides')->assertSessionHas('success');

        $this->assertDatabaseHas('schedule_overrides', ['course_id' => $this->awan->id, 'room_id' => $this->lab3->id, 'start_time' => '14:40:00']);
        $this->get('/overrides')->assertSee('Komputasi Awan')->assertSee('Rapat dosen');
    }

    public function test_case_a_adjacent_time_same_room_is_accepted(): void
    {
        $this->post('/overrides', $this->payload(['start_time' => '14:40', 'end_time' => '16:00']))->assertSessionHasNoErrors();
    }

    public function test_case_b_overlapping_time_same_room_is_rejected(): void
    {
        $this->post('/overrides', $this->payload(['start_time' => '14:00', 'end_time' => '15:30']))->assertSessionHasErrors('start_time');
        $this->assertDatabaseCount('schedule_overrides', 1);
    }

    public function test_case_c_earlier_adjacent_time_is_accepted(): void
    {
        $this->post('/overrides', $this->payload(['start_time' => '12:00', 'end_time' => '13:00']))->assertSessionHasNoErrors();
    }

    public function test_case_d_same_time_different_room_is_accepted(): void
    {
        $this->post('/overrides', $this->payload(['start_time' => '14:00', 'end_time' => '15:30', 'room_id' => $this->lab4->id]))->assertSessionHasNoErrors();
    }

    public function test_conflict_with_regular_course_in_same_room_is_rejected(): void
    {
        Course::create(['name' => 'Keamanan Siber', 'weekday' => 4, 'start_time' => '10:00', 'end_time' => '11:40', 'room_id' => $this->lab3->id, 'student_count' => 30]);   // Kamis

        $this->post('/overrides', $this->payload(['start_time' => '11:00', 'end_time' => '12:00']))->assertSessionHasErrors('start_time');
    }

    public function test_regular_slot_that_is_itself_replaced_does_not_block(): void
    {
        $siber = Course::create(['name' => 'Keamanan Siber', 'weekday' => 4, 'start_time' => '10:00', 'end_time' => '11:40', 'room_id' => $this->lab3->id, 'student_count' => 30]);
        ScheduleOverride::create(['course_id' => $siber->id, 'type' => 'cancelled', 'original_date' => '2026-10-15', 'reason' => 'Libur dosen']);

        $this->post('/overrides', $this->payload(['start_time' => '11:00', 'end_time' => '12:00']))->assertSessionHasNoErrors();
    }

    public function test_capacity_unavailable_room_and_missing_room_are_rejected(): void
    {
        $kecil = Room::create(['name' => 'Ruang Kecil', 'capacity' => 20]);
        $this->post('/overrides', $this->payload(['room_id' => $kecil->id]))->assertSessionHasErrors('room_id');

        $this->lab4->update(['is_available' => false]);
        $this->post('/overrides', $this->payload(['room_id' => $this->lab4->id]))->assertSessionHasErrors('room_id');

        $this->post('/overrides', $this->payload(['room_id' => 999]))->assertSessionHasErrors('room_id');
        $this->assertDatabaseCount('schedule_overrides', 1);
    }

    public function test_original_date_must_match_course_weekday(): void
    {
        $this->post('/overrides', $this->payload(['original_date' => '2026-10-20']))->assertSessionHasErrors('original_date');   // Selasa
    }

    public function test_same_course_and_original_date_cannot_have_two_overrides(): void
    {
        $this->post('/overrides', $this->payload(['course_id' => $this->jarkom->id, 'original_date' => '2026-10-14', 'new_date' => '2026-10-16', 'room_id' => $this->lab4->id]))
            ->assertSessionHasErrors('original_date');
    }

    public function test_past_new_date_and_bad_times_are_rejected(): void
    {
        $this->post('/overrides', $this->payload(['new_date' => '2026-10-01']))->assertSessionHasErrors('new_date');
        $this->post('/overrides', $this->payload(['start_time' => '16:00', 'end_time' => '15:00']))->assertSessionHasErrors('end_time');
        $this->post('/overrides', $this->payload(['reason' => '']))->assertSessionHasErrors('reason');
    }

    public function test_rescheduled_requires_new_schedule_fields(): void
    {
        $this->post('/overrides', $this->payload(['new_date' => '', 'start_time' => '', 'end_time' => '', 'room_id' => '']))
            ->assertSessionHasErrors(['new_date', 'start_time', 'end_time', 'room_id']);
    }

    public function test_cancelled_needs_only_original_date_and_reason(): void
    {
        $this->post('/overrides', ['course_id' => $this->awan->id, 'type' => 'cancelled', 'original_date' => '2026-10-21', 'reason' => 'Dosen sakit'])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('schedule_overrides', ['course_id' => $this->awan->id, 'type' => 'cancelled', 'new_date' => null, 'room_id' => null]);
    }

    public function test_update_and_delete(): void
    {
        $o = ScheduleOverride::first();

        $this->put("/overrides/{$o->id}", ['course_id' => $o->course_id, 'type' => 'rescheduled', 'original_date' => '2026-10-14', 'new_date' => '2026-10-15',
            'start_time' => '13:00', 'end_time' => '15:00', 'room_id' => $this->lab3->id, 'reason' => 'Diperpanjang'])->assertRedirect('/overrides');
        $this->assertDatabaseHas('schedule_overrides', ['id' => $o->id, 'end_time' => '15:00:00', 'reason' => 'Diperpanjang']);

        $this->delete("/overrides/{$o->id}")->assertRedirect('/overrides');
        $this->assertDatabaseMissing('schedule_overrides', ['id' => $o->id]);
    }

    public function test_deleting_a_course_cascades_to_its_overrides(): void
    {
        $this->jarkom->delete();

        $this->assertDatabaseCount('schedule_overrides', 0);
    }
}
