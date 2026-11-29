<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::where('email', 'mahasiswa@edusync.test')->first();
        $monday = now()->startOfWeek();
        $rows = [
            ['Kuis Awan', 'Komputasi Awan', 1, '10:00', true],
            ['Ringkasan Jurnal', 'Keamanan Siber', 3, '12:00', false],
            ['Laporan Praktikum Web', 'Praktik Aplikasi Web', 4, '23:59', false],
        ];
        foreach ($rows as [$title, $course, $offset, $time, $done]) {
            Task::updateOrCreate(
                ['title' => $title],
                ['user_id' => $owner?->id, 'course_id' => Course::where('name', $course)->firstOrFail()->id, 'due_date' => $monday->copy()->addDays($offset)->toDateString(), 'due_time' => $time, 'is_done' => $done],
            );
        }
    }
}
