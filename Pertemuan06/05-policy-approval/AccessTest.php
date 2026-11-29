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

/** Matriks hak akses Pertemuan 6: tamu, mahasiswa, PJ Kelas. */
class AccessTest extends TestCase
{
    use RefreshDatabase;

    private User $pj;

    private User $mhs;

    private User $mhs2;

    private Course $course;     // Rabu 09:40–11:20, R.204 (kapasitas 40)

    private Room $lab3;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-10-07 08:00:00');   // Rabu
        $this->pj = User::factory()->create(['role' => 'pj_kelas']);
        $this->mhs = User::factory()->create();
        $this->mhs2 = User::factory()->create();
        $r204 = Room::create(['name' => 'R.204', 'capacity' => 40]);
        $this->lab3 = Room::create(['name' => 'Lab 3', 'capacity' => 36]);
        $this->course = Course::create(['name' => 'Jaringan Komputer', 'weekday' => 3, 'start_time' => '09:40', 'end_time' => '11:20', 'room_id' => $r204->id, 'student_count' => 30]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function proposal(array $over = []): array
    {
        return array_merge([
            'course_id' => $this->course->id, 'type' => 'rescheduled', 'original_date' => '2026-10-14', 'new_date' => '2026-10-14',
            'start_time' => '13:00', 'end_time' => '14:40', 'room_id' => $this->lab3->id, 'reason' => 'Dosen dinas luar.',
        ], $over);
    }

    private function override(User $owner, string $status = 'pending', array $over = []): ScheduleOverride
    {
        return ScheduleOverride::create(array_merge($this->proposal(), ['user_id' => $owner->id, 'status' => $status], $over));
    }

    // ---------- Tamu ----------

    public function test_guest_can_view_public_pages(): void
    {
        $this->get('/calendar')->assertOk()->assertSee('Masuk');
        $this->get('/courses')->assertOk()->assertSee('Jaringan Komputer');
        $this->get('/rooms')->assertOk()->assertSee('R.204');
    }

    public function test_guest_is_redirected_to_login_on_protected_pages(): void
    {
        foreach (['/dashboard', '/overrides', '/overrides/create', '/tasks', '/tasks/create', '/courses/create', '/rooms/create', '/profile'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_guest_sees_no_tasks_in_calendar(): void
    {
        Task::create(['user_id' => $this->mhs->id, 'course_id' => $this->course->id, 'title' => 'Rahasia Mhs', 'due_date' => '2026-10-08', 'due_time' => '10:00']);

        $this->get('/calendar')->assertOk()->assertDontSee('Rahasia Mhs');
    }

    // ---------- Registrasi, login, logout ----------

    public function test_register_creates_mahasiswa_and_cannot_choose_role(): void
    {
        $this->post('/register', ['name' => 'Budi', 'email' => 'budi@example.test', 'password' => 'password123', 'password_confirmation' => 'password123', 'role' => 'pj_kelas'])
            ->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', ['email' => 'budi@example.test', 'role' => 'mahasiswa']);
        $this->assertDatabaseMissing('users', ['email' => 'budi@example.test', 'role' => 'pj_kelas']);
    }

    public function test_wrong_password_is_rejected_and_logout_works(): void
    {
        $this->post('/login', ['email' => $this->mhs->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => $this->mhs->email, 'password' => 'password'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->mhs);

        $this->post('/logout');
        $this->assertGuest();
        $this->get('/dashboard')->assertRedirect('/login');
    }

    // ---------- Middleware role ----------

    public function test_mahasiswa_gets_403_on_pj_kelas_areas(): void
    {
        $this->actingAs($this->mhs);

        $this->get('/courses/create')->assertForbidden();
        $this->get('/rooms/create')->assertForbidden();
        $this->post('/rooms', ['name' => 'Lab 9', 'capacity' => 20, 'is_available' => 1])->assertForbidden();
        $this->delete('/courses/'.$this->course->id)->assertForbidden();
        $this->assertDatabaseHas('courses', ['id' => $this->course->id]);
    }

    public function test_pj_kelas_can_manage_courses_and_rooms(): void
    {
        $this->actingAs($this->pj);

        $this->get('/courses/create')->assertOk();
        $this->post('/rooms', ['name' => 'Lab 9', 'capacity' => 20, 'is_available' => 1])->assertRedirect('/rooms');
        $this->assertDatabaseHas('rooms', ['name' => 'Lab 9']);
    }

    // ---------- Usulan kuliah pengganti: user_id, status, kepemilikan ----------

    public function test_mahasiswa_proposal_is_pending_and_owned_by_login_user_even_if_form_lies(): void
    {
        $this->actingAs($this->mhs)->post('/overrides', $this->proposal(['user_id' => $this->mhs2->id, 'status' => 'approved']))->assertRedirect('/overrides');

        $this->assertDatabaseHas('schedule_overrides', ['user_id' => $this->mhs->id, 'status' => 'pending']);
        $this->assertDatabaseMissing('schedule_overrides', ['user_id' => $this->mhs2->id]);
    }

    public function test_pj_kelas_publishes_directly_as_approved(): void
    {
        $this->actingAs($this->pj)->post('/overrides', $this->proposal())->assertRedirect('/overrides');

        $this->assertDatabaseHas('schedule_overrides', ['user_id' => $this->pj->id, 'status' => 'approved']);
    }

    public function test_mahasiswa_sees_only_own_proposals_and_approved_ones(): void
    {
        $this->override($this->mhs, 'pending', ['reason' => 'milik-mhs-satu']);
        $this->override($this->mhs2, 'pending', ['original_date' => '2026-10-21', 'new_date' => '2026-10-21', 'reason' => 'milik-mhs-dua']);
        $this->override($this->pj, 'approved', ['original_date' => '2026-10-28', 'new_date' => '2026-10-28', 'reason' => 'resmi-pj']);

        $this->actingAs($this->mhs)->get('/overrides')->assertOk()
            ->assertSee('milik-mhs-satu')->assertSee('resmi-pj')->assertDontSee('milik-mhs-dua');
        $this->actingAs($this->pj)->get('/overrides')->assertOk()
            ->assertSee('milik-mhs-satu')->assertSee('milik-mhs-dua')->assertSee('resmi-pj');
    }

    public function test_other_students_proposal_edit_is_403(): void
    {
        $o = $this->override($this->mhs2);

        $this->actingAs($this->mhs);
        $this->get("/overrides/{$o->id}/edit")->assertForbidden();
        $this->put("/overrides/{$o->id}", $this->proposal(['reason' => 'dibajak']))->assertForbidden();
        $this->delete("/overrides/{$o->id}")->assertForbidden();
        $this->assertDatabaseHas('schedule_overrides', ['id' => $o->id, 'reason' => 'Dosen dinas luar.']);
    }

    public function test_owner_can_edit_while_pending_but_not_after_approved(): void
    {
        $o = $this->override($this->mhs);
        $this->actingAs($this->mhs);

        $this->put("/overrides/{$o->id}", $this->proposal(['reason' => 'revisi alasan']))->assertRedirect('/overrides');
        $this->assertDatabaseHas('schedule_overrides', ['id' => $o->id, 'reason' => 'revisi alasan', 'status' => 'pending']);

        $o->update(['status' => 'approved']);
        $this->get("/overrides/{$o->id}/edit")->assertForbidden();
        $this->put("/overrides/{$o->id}", $this->proposal(['reason' => 'ubah lagi']))->assertForbidden();
        $this->delete("/overrides/{$o->id}")->assertForbidden();
    }

    // ---------- Persetujuan ----------

    public function test_mahasiswa_cannot_approve_or_reject(): void
    {
        $o = $this->override($this->mhs);

        $this->actingAs($this->mhs);
        $this->patch("/overrides/{$o->id}/approve")->assertForbidden();
        $this->patch("/overrides/{$o->id}/reject")->assertForbidden();
        $this->assertDatabaseHas('schedule_overrides', ['id' => $o->id, 'status' => 'pending']);
    }

    public function test_pj_kelas_approves_and_calendar_changes_only_then(): void
    {
        $o = $this->override($this->mhs);
        $week = '/calendar?week=2026-10-12';

        $this->get($week)->assertDontSee('card card--pengganti', false);   // pending belum mengubah kalender

        $this->actingAs($this->pj)->patch("/overrides/{$o->id}/approve")->assertRedirect()->assertSessionHas('success');
        $this->assertDatabaseHas('schedule_overrides', ['id' => $o->id, 'status' => 'approved']);

        $html = $this->get($week)->assertOk()->getContent();
        $this->assertSame(1, substr_count($html, 'card card--pengganti'));
    }

    public function test_pending_proposal_holds_the_room_and_rejection_frees_it(): void
    {
        $o = $this->override($this->mhs);   // pending: Jaringan Komputer → Lab 3, 14 Okt 13:00–14:40
        $clash = $this->proposal(['course_id' => $this->otherCourse()->id, 'start_time' => '14:00', 'end_time' => '15:00']);

        // usulan lain di ruang & jam yang bertumpuk ditolak selama usulan pertama masih menunggu
        $this->actingAs($this->mhs2)->post('/overrides', $clash)->assertSessionHasErrors('start_time');

        $this->actingAs($this->pj)->patch("/overrides/{$o->id}/reject");
        $this->assertDatabaseHas('schedule_overrides', ['id' => $o->id, 'status' => 'rejected']);

        // setelah ditolak, ruang dan jam bebas kembali
        $this->actingAs($this->mhs2)->post('/overrides', $clash)->assertSessionHasNoErrors();
    }

    private function otherCourse(): Course
    {
        return Course::create(['name' => 'Komputasi Awan', 'weekday' => 3, 'start_time' => '15:00', 'end_time' => '16:40', 'room_id' => Room::where('name', 'R.204')->first()->id, 'student_count' => 30]);
    }

    public function test_already_reviewed_proposal_cannot_be_reviewed_again(): void
    {
        $o = $this->override($this->mhs, 'rejected');

        $this->actingAs($this->pj)->patch("/overrides/{$o->id}/approve")->assertForbidden();
        $this->assertDatabaseHas('schedule_overrides', ['id' => $o->id, 'status' => 'rejected']);
    }

    public function test_owner_can_withdraw_rejected_proposal(): void
    {
        $o = $this->override($this->mhs, 'rejected');

        $this->actingAs($this->mhs)->delete("/overrides/{$o->id}")->assertRedirect('/overrides');
        $this->assertDatabaseMissing('schedule_overrides', ['id' => $o->id]);
    }

    // ---------- Tugas pribadi ----------

    public function test_task_owner_is_set_from_login_and_tasks_are_private(): void
    {
        $this->actingAs($this->mhs)->post('/tasks', ['course_id' => $this->course->id, 'title' => 'Tugas Mhs Satu', 'due_date' => '2026-10-09', 'due_time' => '23:59', 'user_id' => $this->mhs2->id])
            ->assertRedirect('/tasks');
        $task = Task::where('title', 'Tugas Mhs Satu')->firstOrFail();
        $this->assertSame($this->mhs->id, $task->user_id);

        $this->actingAs($this->mhs2)->get('/tasks')->assertOk()->assertDontSee('Tugas Mhs Satu');
        $this->get("/tasks/{$task->id}/edit")->assertForbidden();
        $this->patch("/tasks/{$task->id}/toggle")->assertForbidden();
        $this->delete("/tasks/{$task->id}")->assertForbidden();
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'is_done' => false]);

        $this->actingAs($this->mhs)->patch("/tasks/{$task->id}/toggle")->assertRedirect();
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'is_done' => true]);
    }

    // ---------- Dashboard dan UI sesuai peran ----------

    public function test_dashboard_shows_name_role_and_counts(): void
    {
        $this->override($this->mhs);

        $this->actingAs($this->mhs)->get('/dashboard')->assertOk()->assertSee($this->mhs->name)->assertSee('Mahasiswa')->assertDontSee('Menunggu keputusanmu');
        $this->actingAs($this->pj)->get('/dashboard')->assertOk()->assertSee('PJ Kelas')->assertSee('Menunggu keputusanmu')->assertSee('Setujui');
    }

    public function test_buttons_follow_role(): void
    {
        $this->actingAs($this->mhs)->get('/courses')->assertOk()->assertDontSee('+ Tambah Mata Kuliah')->assertDontSee('Hapus');
        $this->actingAs($this->pj)->get('/courses')->assertOk()->assertSee('+ Tambah Mata Kuliah')->assertSee('Hapus');
    }
}
