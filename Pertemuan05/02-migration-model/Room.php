<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = ['name', 'capacity', 'is_available'];

    protected function casts(): array
    {
        return ['capacity' => 'integer', 'is_available' => 'boolean'];
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    public function overrides(): HasMany
    {
        return $this->hasMany(ScheduleOverride::class);
    }

    /** Opsi untuk <select>: id => "Nama (kapasitas N)". */
    public static function options(): array
    {
        return static::orderBy('name')->get()->mapWithKeys(fn ($r) => [$r->id => "{$r->name} (kapasitas {$r->capacity})".($r->is_available ? '' : ' – tidak tersedia')])->all();
    }
}
