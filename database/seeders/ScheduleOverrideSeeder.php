<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Room;
use App\Models\ScheduleOverride;
use App\Models\User;
use Illuminate\Database\Seeder;

class ScheduleOverrideSeeder extends Seeder
{
    public function run(): void
    {
        $pj = User::where('email', 'pj@edusync.test')->first();
        $mhs = User::where('email', 'mahasiswa@edusync.test')->first();
        $monday = now()->startOfWeek();

        // 1) Sudah disetujui (dipublikasikan langsung oleh PJ Kelas) — tampil di kalender pekan ini.
        $course = Course::where('name', 'Jaringan Komputer')->firstOrFail();
        ScheduleOverride::updateOrCreate(
            ['course_id' => $course->id, 'original_date' => $monday->copy()->addDays(2)->toDateString()],
            ['user_id' => $pj?->id, 'status' => 'approved', 'type' => 'rescheduled', 'new_date' => $monday->copy()->addDays(2)->toDateString(), 'start_time' => '13:00', 'end_time' => '14:40', 'room_id' => Room::where('name', 'Lab 3')->firstOrFail()->id, 'reason' => 'Dosen dinas luar; kuliah digeser ke siang.'],
        );

        // 2) Usulan mahasiswa yang MASIH MENUNGGU — bahan demo setujui/tolak oleh PJ Kelas (pekan depan).
        $course = Course::where('name', 'Probabilitas dan Statistika')->firstOrFail();
        $friday = $monday->copy()->addWeek()->addDays(4)->toDateString();
        ScheduleOverride::updateOrCreate(
            ['course_id' => $course->id, 'original_date' => $friday],
            ['user_id' => $mhs?->id, 'status' => 'pending', 'type' => 'rescheduled', 'new_date' => $friday, 'start_time' => '13:00', 'end_time' => '14:40', 'room_id' => Room::where('name', 'R.210')->firstOrFail()->id, 'reason' => 'Bentrok dengan kegiatan himpunan pagi hari.'],
        );
    }
}
