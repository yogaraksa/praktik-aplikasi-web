<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/** Akun uji. Password dari config('edusync.seed_password'); di produksi diatur lewat SEED_PASSWORD. */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            ['pj@edusync.test', 'Rina Pratama', User::ROLE_PJ_KELAS],
            ['mahasiswa@edusync.test', 'Budi Santoso', User::ROLE_MAHASISWA],
            ['mahasiswa2@edusync.test', 'Dewi Lestari', User::ROLE_MAHASISWA],
        ];

        foreach ($akun as [$email, $name, $role]) {
            User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => Hash::make(config('edusync.seed_password')), 'role' => $role],
            );
        }
    }
}
