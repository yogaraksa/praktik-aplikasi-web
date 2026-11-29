<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoomCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Sejak Pertemuan 6 semua fitur wajib login: uji sebagai PJ Kelas (boleh semuanya).
        $this->actingAs(User::factory()->create(['role' => 'pj_kelas']));
    }

    public function test_read_index_shows_rooms_from_database(): void
    {
        Room::create(['name' => 'Lab Jaringan', 'capacity' => 30]);

        $this->get('/rooms')->assertOk()->assertSee('Lab Jaringan')->assertSee('30');
    }

    public function test_create_saves_room(): void
    {
        $this->post('/rooms', ['name' => 'Lab 5', 'capacity' => 36, 'is_available' => 1])->assertRedirect('/rooms')->assertSessionHas('success');

        $this->assertDatabaseHas('rooms', ['name' => 'Lab 5', 'capacity' => 36, 'is_available' => true]);
    }

    public function test_required_numeric_and_unique_validation(): void
    {
        $this->post('/rooms', [])->assertSessionHasErrors(['name', 'capacity']);
        $this->post('/rooms', ['name' => 'X', 'capacity' => 'banyak'])->assertSessionHasErrors('capacity');
        $this->post('/rooms', ['name' => 'X', 'capacity' => 0])->assertSessionHasErrors('capacity');

        Room::create(['name' => 'Lab 5', 'capacity' => 20]);
        $this->post('/rooms', ['name' => 'Lab 5', 'capacity' => 20])->assertSessionHasErrors('name');
        $this->assertDatabaseCount('rooms', 1);
    }

    public function test_show_by_id_update_and_delete(): void
    {
        $r = Room::create(['name' => 'Lab 5', 'capacity' => 20]);

        $this->get("/rooms/{$r->id}")->assertOk()->assertSee('Lab 5');
        $this->get('/rooms/9999')->assertNotFound();
        $this->put("/rooms/{$r->id}", ['name' => 'Lab 5', 'capacity' => 44, 'is_available' => 0])->assertRedirect('/rooms');
        $this->assertDatabaseHas('rooms', ['id' => $r->id, 'capacity' => 44, 'is_available' => false]);
        $this->delete("/rooms/{$r->id}")->assertRedirect('/rooms');
        $this->assertDatabaseMissing('rooms', ['id' => $r->id]);
    }

    public function test_room_in_use_cannot_be_deleted(): void
    {
        $r = Room::create(['name' => 'R.1', 'capacity' => 40]);
        Course::create(['name' => 'Basis Data', 'weekday' => 2, 'start_time' => '08:00', 'end_time' => '09:40', 'room_id' => $r->id, 'student_count' => 32]);

        $this->delete("/rooms/{$r->id}")->assertRedirect()->assertSessionHas('error');
        $this->assertDatabaseHas('rooms', ['id' => $r->id]);
    }
}
