<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Room;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;

    protected function setUp(): void
    {
        parent::setUp();
        // Sejak Pertemuan 6 semua fitur wajib login: uji sebagai PJ Kelas (boleh semuanya).
        $this->actingAs(User::factory()->create(['role' => 'pj_kelas']));
        Carbon::setTestNow('2026-10-07 08:00:00');
        $this->course = Course::create(['name' => 'Praktik Aplikasi Web', 'weekday' => 1, 'start_time' => '07:00', 'end_time' => '09:30', 'room_id' => Room::create(['name' => 'Lab 2', 'capacity' => 36])->id, 'student_count' => 32]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function valid(array $over = []): array
    {
        return array_merge(['course_id' => $this->course->id, 'title' => 'Laporan Praktikum Web', 'due_date' => '2026-10-09', 'due_time' => '23:59', 'note' => 'Format PDF'], $over);
    }

    public function test_create_saves_task_including_note(): void
    {
        $this->post('/tasks', $this->valid())->assertRedirect('/tasks')->assertSessionHas('success');

        $this->assertDatabaseHas('tasks', ['title' => 'Laporan Praktikum Web', 'due_time' => '23:59:00', 'note' => 'Format PDF', 'is_done' => false]);
    }

    public function test_title_and_due_date_are_required(): void
    {
        $this->post('/tasks', $this->valid(['title' => '', 'due_date' => '']))->assertSessionHasErrors(['title', 'due_date']);
        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_past_due_date_needs_confirmation(): void
    {
        $this->post('/tasks', $this->valid(['due_date' => '2026-10-01']))->assertSessionHasErrors('due_date');
        $this->assertDatabaseCount('tasks', 0);

        $this->post('/tasks', $this->valid(['due_date' => '2026-10-01', 'confirm_past' => 1]))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('tasks', 1);
    }

    public function test_toggle_flips_done_status_in_database(): void
    {
        $t = Task::create($this->valid());

        $this->patch("/tasks/{$t->id}/toggle")->assertRedirect();
        $this->assertDatabaseHas('tasks', ['id' => $t->id, 'is_done' => true]);

        $this->patch("/tasks/{$t->id}/toggle");
        $this->assertDatabaseHas('tasks', ['id' => $t->id, 'is_done' => false]);
    }

    public function test_update_and_delete(): void
    {
        $t = Task::create($this->valid());

        $this->put("/tasks/{$t->id}", $this->valid(['title' => 'Revisi Laporan']))->assertRedirect('/tasks');
        $this->assertDatabaseHas('tasks', ['id' => $t->id, 'title' => 'Revisi Laporan']);

        $this->delete("/tasks/{$t->id}")->assertRedirect('/tasks');
        $this->assertDatabaseMissing('tasks', ['id' => $t->id]);
    }

    public function test_list_shows_course_name_through_relation(): void
    {
        Task::create($this->valid());

        $this->get('/tasks')->assertSee('Laporan Praktikum Web')->assertSee('Praktik Aplikasi Web');
    }
}
