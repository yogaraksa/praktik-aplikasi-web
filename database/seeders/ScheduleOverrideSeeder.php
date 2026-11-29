<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Room;
use App\Models\ScheduleOverride;
use Illuminate\Database\Seeder;

class ScheduleOverrideSeeder extends Seeder
{
    public function run(): void
    {
        $monday = now()->startOfWeek();
        $course = Course::where('name', 'Jaringan Komputer')->firstOrFail();

        ScheduleOverride::updateOrCreate(
            ['course_id' => $course->id, 'original_date' => $monday->copy()->addDays(2)->toDateString()],
            ['type' => 'rescheduled', 'new_date' => $monday->copy()->addDays(2)->toDateString(), 'start_time' => '13:00', 'end_time' => '14:40', 'room_id' => Room::where('name', 'Lab 3')->firstOrFail()->id, 'reason' => 'Dosen dinas luar; kuliah digeser ke siang.'],
        );
    }
}
