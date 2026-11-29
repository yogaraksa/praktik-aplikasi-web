<?php

namespace App\Models;

use App\Support\Times;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    protected $fillable = ['user_id', 'course_id', 'title', 'due_date', 'due_time', 'note', 'is_done'];

    protected function casts(): array
    {
        return ['due_date' => 'date', 'is_done' => 'boolean'];
    }

    protected function dueTime(): Attribute
    {
        return Attribute::make(set: fn ($v) => Times::normalize($v));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function getDueHmAttribute(): string
    {
        return substr((string) $this->due_time, 0, 5);
    }
}
