<?php

namespace App\Models;

use App\Support\Times;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    public const DAYS = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'];

    protected $fillable = ['name', 'weekday', 'start_time', 'end_time', 'room_id', 'student_count', 'is_active'];

    protected function casts(): array
    {
        return ['weekday' => 'integer', 'is_active' => 'boolean'];
    }

    protected function startTime(): Attribute
    {
        return Attribute::make(set: fn ($v) => Times::normalize($v));
    }

    protected function endTime(): Attribute
    {
        return Attribute::make(set: fn ($v) => Times::normalize($v));
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function overrides(): HasMany
    {
        return $this->hasMany(ScheduleOverride::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function getDayNameAttribute(): string
    {
        return self::DAYS[$this->weekday] ?? '-';
    }

    public function getStartHmAttribute(): string
    {
        return substr((string) $this->start_time, 0, 5);
    }

    public function getEndHmAttribute(): string
    {
        return substr((string) $this->end_time, 0, 5);
    }
}
