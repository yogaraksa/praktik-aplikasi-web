<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            ['R.105', 40, true], ['R.204', 40, true], ['R.210', 40, true], ['R.301', 40, true],
            ['Lab 2', 36, true], ['Lab 3', 36, true], ['Lab 4', 24, true], ['Aula Mini', 80, false],
        ];
        foreach ($rooms as [$name, $capacity, $available]) {
            Room::updateOrCreate(['name' => $name], ['capacity' => $capacity, 'is_available' => $available]);
        }
    }
}
