<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseCrudTest extends TestCase
{
    use RefreshDatabase;

    private Room $r101;

    private Room $lab1;

    protected function setUp(): void
    {
        parent::setUp();
        // Sejak Pertemuan 6 semua fitur wajib login: uji sebagai PJ Kelas (boleh semuanya).
        $this->actingAs(User::factory()->create(['role' => 'pj_kelas']));
        $this->r101 = Room::create(['name' => 'R.101', 'capacity' => 40]);
        $this->lab1 = Room::create(['name' => 'Lab 1', 'capacity' => 36]);
    }

    private function valid(array $over = []): array
    {
        return array_merge(['name' => 'Basis Data', 'weekday' => 2, 'start_time' => '08:00', 'end_time' => '09:40', 'room_id' => $this->r101->id, 'student_count' => 32, 'is_active' => 1], $over);
    }

    public function test_read_index_shows_data_and_room_name_through_relation(): void
    {
        Course::create($this->valid(['name' => 'Kecerdasan Buatan']));

        $this->get('/courses')->assertOk()->assertSee('Kecerdasan Buatan')->assertSee('R.101');
    }

    public function test_create_saves_record(): void
    {
        $this->post('/courses', $this->valid())->assertRedirect('/courses')->assertSessionHas('success');

        $this->assertDatabaseHas('courses', ['name' => 'Basis Data', 'weekday' => 2, 'start_time' => '08:00:00', 'room_id' => $this->r101->id]);
    }

    public function test_required_fields_are_validated(): void
    {
        $this->post('/courses', [])->assertSessionHasErrors(['name', 'weekday', 'start_time', 'end_time', 'room_id', 'student_count']);
        $this->assertDatabaseCount('courses', 0);
    }

    public function test_time_weekday_and_room_rules(): void
    {
        $this->post('/courses', $this->valid(['start_time' => '10:00', 'end_time' => '09:00']))->assertSessionHasErrors('end_time');
        $this->post('/courses', $this->valid(['weekday' => 7]))->assertSessionHasErrors('weekday');
        $this->post('/courses', $this->valid(['room_id' => 999]))->assertSessionHasErrors('room_id');
    }

    public function test_capacity_must_fit_student_count(): void
    {
        $this->post('/courses', $this->valid(['room_id' => $this->lab1->id, 'student_count' => 40]))->assertSessionHasErrors('room_id');
        $this->post('/courses', $this->valid(['room_id' => $this->lab1->id, 'student_count' => 36]))->assertSessionHasNoErrors();
    }

    public function test_unavailable_room_is_rejected(): void
    {
        $this->lab1->update(['is_available' => false]);

        $this->post('/courses', $this->valid(['room_id' => $this->lab1->id]))->assertSessionHasErrors('room_id');
    }

    public function test_update_changes_database(): void
    {
        $c = Course::create($this->valid());

        $this->put("/courses/{$c->id}", $this->valid(['room_id' => $this->lab1->id]))->assertRedirect('/courses');

        $this->assertDatabaseHas('courses', ['id' => $c->id, 'room_id' => $this->lab1->id]);
    }

    public function test_delete_removes_record(): void
    {
        $c = Course::create($this->valid());

        $this->delete("/courses/{$c->id}")->assertRedirect('/courses');

        $this->assertDatabaseMissing('courses', ['id' => $c->id]);
    }

    public function test_show_displays_detail_by_id(): void
    {
        $c = Course::create($this->valid(['name' => 'Etika Profesi']));

        $this->get("/courses/{$c->id}")->assertOk()->assertSee('Etika Profesi')->assertSee('R.101');
        $this->get('/courses/9999')->assertNotFound();
    }

    public function test_room_conflict_between_courses_is_rejected(): void
    {
        Course::create($this->valid(['name' => 'Lama', 'start_time' => '09:00', 'end_time' => '11:00', 'room_id' => $this->lab1->id]));

        $this->post('/courses', $this->valid(['name' => 'B', 'start_time' => '10:00', 'end_time' => '12:00', 'room_id' => $this->lab1->id]))->assertSessionHasErrors('room_id');
        $this->post('/courses', $this->valid(['name' => 'C', 'start_time' => '11:00', 'end_time' => '13:00', 'room_id' => $this->lab1->id]))->assertSessionHasNoErrors();
        $this->post('/courses', $this->valid(['name' => 'D', 'start_time' => '10:00', 'end_time' => '12:00', 'room_id' => $this->r101->id]))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('courses', 3);
    }

    public function test_editing_a_course_does_not_conflict_with_itself(): void
    {
        $c = Course::create($this->valid());

        $this->put("/courses/{$c->id}", $this->valid(['end_time' => '10:00']))->assertSessionHasNoErrors();
    }
}
