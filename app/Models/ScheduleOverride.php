<?php

namespace App\Models;

use App\Support\Times;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduleOverride extends Model
{
    public const TYPES = ['rescheduled' => 'Kuliah pengganti', 'cancelled' => 'Kelas ditiadakan'];

    public const STATUSES = ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'];

    /** user_id & status TIDAK diambil dari input form: diisi controller dari pengguna yang login. */
    protected $fillable = ['user_id', 'status', 'course_id', 'type', 'original_date', 'new_date', 'start_time', 'end_time', 'room_id', 'reason'];

    protected function casts(): array
    {
        return ['original_date' => 'date', 'new_date' => 'date'];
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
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
