<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // UserSeeder lebih dulu: tugas dan pengganti butuh user_id.
        $this->call([UserSeeder::class, RoomSeeder::class, CourseSeeder::class, ScheduleOverrideSeeder::class, TaskSeeder::class]);
    }
}
