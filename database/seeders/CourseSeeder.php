<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Room;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Praktik Aplikasi Web', 1, '07:00', '09:30', 'Lab 2'],
            ['Komputasi Awan', 2, '13:00', '14:40', 'R.105'],
            ['Jaringan Komputer', 3, '09:40', '11:20', 'R.204'],
            ['Keamanan Siber', 4, '10:00', '11:40', 'R.301'],
            ['Probabilitas dan Statistika', 5, '08:00', '09:40', 'R.210'],
        ];
        foreach ($data as [$name, $weekday, $start, $end, $room]) {
            Course::updateOrCreate(['name' => $name], ['weekday' => $weekday, 'start_time' => $start, 'end_time' => $end, 'room_id' => Room::where('name', $room)->firstOrFail()->id, 'student_count' => 32, 'is_active' => true]);
        }
    }
}
