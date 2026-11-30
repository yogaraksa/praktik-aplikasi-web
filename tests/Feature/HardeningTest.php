<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Room;
use App\Models\ScheduleOverride;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Perbaikan hasil review: kebocoran halaman publik, bentrok jadwal rutin vs pengganti, dan penjaga PJ Kelas. */
class HardeningTest extends TestCase
{
    use RefreshDatabase;

    private User $pj;

    private User $mhs;

    private Room $ra;

    private Room $rb;

    private Course $kamis;      // Kamis 08:00–09:40 di RA

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-10-07 08:00:00');   // Rabu
        $this->pj = User::factory()->create(['role' => 'pj_kelas']);
        $this->mhs = User::factory()->create();
        $this->ra = Room::create(['name' => 'RA', 'capacity' => 40]);
        $this->rb = Room::create(['name' => 'RB', 'capacity' => 40]);
        $this->kamis = Course::create(['name' => 'Kuliah Kamis', 'weekday' => 4, 'start_time' => '08:00', 'end_time' => '09:40', 'room_id' => $this->ra->id, 'student_count' => 30]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function override(string $status, array $over = []): ScheduleOverride
    {
        return ScheduleOverride::create(array_merge([
            'user_id' => $this->mhs->id, 'status' => $status, 'course_id' => $this->kamis->id, 'type' => 'rescheduled',
            'original_date' => '2026-10-15', 'new_date' => '2026-10-13', 'start_time' => '13:11', 'end_time' => '14:22',
            'room_id' => $this->rb->id, 'reason' => 'alasan',
        ], $over));
    }

    private function coursePayload(array $over = []): array
    {
        return array_merge(['name' => 'Kuliah Baru', 'weekday' => 2, 'start_time' => '13:00', 'end_time' => '14:40', 'room_id' => $this->rb->id, 'student_count' => 30, 'is_active' => 1], $over);
    }

    // ---------- Kebocoran halaman publik ----------

    public function test_guest_does_not_see_pending_or_rejected_overrides_in_room_pages(): void
    {
        $this->override('pending');
        $this->override('rejected', ['course_id' => Course::create(['name' => 'Kuliah Jumat', 'weekday' => 5, 'start_time' => '08:00', 'end_time' => '09:40', 'room_id' => $this->ra->id, 'student_count' => 30])->id, 'original_date' => '2026-10-16', 'new_date' => '2026-10-16', 'start_time' => '15:33', 'end_time' => '16:44']);

        $this->get('/rooms/'.$this->rb->id)->assertOk()->assertDontSee('13:11')->assertDontSee('15:33');
        $this->assertStringContainsString('0 jadwal · 0 pengganti', preg_replace('/\s+/', ' ', $this->get('/rooms')->getContent()));
    }

    public function test_guest_sees_approved_override_in_room_pages(): void
    {
        $this->override('approved');

        $this->get('/rooms/'.$this->rb->id)->assertOk()->assertSee('13:11');
        $this->assertStringContainsString('0 jadwal · 1 pengganti', preg_replace('/\s+/', ' ', $this->get('/rooms')->getContent()));
    }

    // ---------- Jadwal rutin vs kuliah pengganti ----------

    public function test_new_course_cannot_take_room_held_by_approved_override(): void
    {
        $this->override('approved', ['start_time' => '13:00', 'end_time' => '14:40']);   // Selasa 13 Okt, RB

        $this->actingAs($this->pj)->post('/courses', $this->coursePayload())->assertSessionHasErrors('room_id');
        $this->assertDatabaseMissing('courses', ['name' => 'Kuliah Baru']);
    }

    public function test_new_course_cannot_take_room_held_by_pending_override(): void
    {
        $this->override('pending', ['start_time' => '13:00', 'end_time' => '14:40']);

        $this->actingAs($this->pj)->post('/courses', $this->coursePayload())->assertSessionHasErrors('room_id');
    }

    public function test_rejected_override_does_not_block_a_new_course(): void
    {
        $this->override('rejected', ['start_time' => '13:00', 'end_time' => '14:40']);

        $this->actingAs($this->pj)->post('/courses', $this->coursePayload())->assertSessionHasNoErrors();
        $this->assertDatabaseHas('courses', ['name' => 'Kuliah Baru']);
    }

    public function test_adjacent_time_or_other_weekday_is_not_blocked_by_override(): void
    {
        $this->override('approved', ['start_time' => '13:00', 'end_time' => '14:40']);   // Selasa

        $this->actingAs($this->pj)->post('/courses', $this->coursePayload(['start_time' => '14:40', 'end_time' => '16:00']))->assertSessionHasNoErrors();   // bersambung
        $this->actingAs($this->pj)->post('/courses', $this->coursePayload(['name' => 'Rabu', 'weekday' => 3]))->assertSessionHasNoErrors();               // hari lain
    }

    public function test_course_is_not_blocked_by_its_own_override(): void
    {
        $this->override('approved', ['start_time' => '13:00', 'end_time' => '14:40']);

        // Kuliah Kamis sendiri dipindah ke RB Selasa 13:00; mengubah namanya tidak boleh dianggap bentrok dengan dirinya.
        $this->actingAs($this->pj)->put('/courses/'.$this->kamis->id, ['name' => 'Kuliah Kamis (baru)', 'weekday' => 4, 'start_time' => '08:00', 'end_time' => '09:40', 'room_id' => $this->ra->id, 'student_count' => 30, 'is_active' => 1])
            ->assertSessionHasNoErrors();
    }

    public function test_changing_weekday_is_refused_while_future_override_exists(): void
    {
        $this->override('approved');

        $this->actingAs($this->pj)->put('/courses/'.$this->kamis->id, ['name' => 'Kuliah Kamis', 'weekday' => 2, 'start_time' => '08:00', 'end_time' => '09:40', 'room_id' => $this->ra->id, 'student_count' => 30, 'is_active' => 1])
            ->assertSessionHasErrors('weekday');
        $this->assertSame(4, $this->kamis->fresh()->weekday);
    }

    public function test_changing_weekday_is_allowed_without_future_override(): void
    {
        $this->actingAs($this->pj)->put('/courses/'.$this->kamis->id, ['name' => 'Kuliah Kamis', 'weekday' => 2, 'start_time' => '08:00', 'end_time' => '09:40', 'room_id' => $this->ra->id, 'student_count' => 30, 'is_active' => 1])
            ->assertSessionHasNoErrors();
        $this->assertSame(2, $this->kamis->fresh()->weekday);
    }

    // ---------- PJ Kelas terakhir ----------

    public function test_last_pj_kelas_cannot_delete_own_account(): void
    {
        $this->actingAs($this->pj)->delete('/profile', ['password' => 'password'])->assertRedirect('/profile');

        $this->assertDatabaseHas('users', ['id' => $this->pj->id]);
    }

    public function test_pj_kelas_can_delete_own_account_when_another_pj_exists(): void
    {
        User::factory()->create(['role' => 'pj_kelas']);

        $this->actingAs($this->pj)->delete('/profile', ['password' => 'password'])->assertRedirect('/');

        $this->assertDatabaseMissing('users', ['id' => $this->pj->id]);
    }

    public function test_mahasiswa_can_still_delete_own_account(): void
    {
        $this->actingAs($this->mhs)->delete('/profile', ['password' => 'password'])->assertRedirect('/');

        $this->assertDatabaseMissing('users', ['id' => $this->mhs->id]);
    }

    // ---------- Bahasa ----------

    public function test_login_error_is_in_indonesian(): void
    {
        $this->app->setLocale('id');

        $this->post('/login', ['email' => $this->mhs->email, 'password' => 'salah'])->assertSessionHasErrors(['email' => 'Email atau password salah.']);
    }
}
