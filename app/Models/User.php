<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Catatan keamanan: "role" ada di #[Fillable] agar seeder bisa mengisinya.
 * Karena itu JANGAN PERNAH menulis User::create($request->all()) —
 * pengguna bisa menyisipkan role=pj_kelas lewat form. Registrasi Breeze mengisi field satu per satu,
 * sehingga akun baru selalu berperan "mahasiswa" (default kolom).
 */
#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_MAHASISWA = 'mahasiswa';

    public const ROLE_PJ_KELAS = 'pj_kelas';

    public const ROLES = [self::ROLE_MAHASISWA => 'Mahasiswa', self::ROLE_PJ_KELAS => 'PJ Kelas'];

    /** Nilai awal model baru (sama dengan default kolom di basis data). */
    protected $attributes = ['role' => self::ROLE_MAHASISWA];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isPjKelas(): bool
    {
        return $this->role === self::ROLE_PJ_KELAS;
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }

    public function overrides(): HasMany
    {
        return $this->hasMany(ScheduleOverride::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
