<?php

namespace App\Support;

use App\Models\Course;
use App\Models\ScheduleOverride;
use Carbon\CarbonInterface;

/** Aturan bisnis: bentrok ruang. Dua slot bentrok bila ruang sama, hari/tanggal sama, dan jamnya tumpang tindih. */
final class Conflicts
{
    /** Jadwal rutin lain yang memakai ruang sama pada hari dan jam yang tumpang tindih. */
    public static function course(int $weekday, int $roomId, string $start, string $end, ?int $ignoreCourseId = null): ?Course
    {
        return Course::query()
            ->where('is_active', true)
            ->where('weekday', $weekday)
            ->where('room_id', $roomId)
            ->where('start_time', '<', Times::normalize($end))
            ->where('end_time', '>', Times::normalize($start))
            ->when($ignoreCourseId, fn ($q) => $q->where('id', '!=', $ignoreCourseId))
            ->first();
    }

    /**
     * Jadwal rutin (baru/diubah) vs kuliah pengganti yang MENAHAN ruang (pending/approved) pada tanggal mendatang
     * yang jatuh di hari yang sama. Pengganti milik mata kuliah itu sendiri diabaikan.
     */
    public static function courseVsOverride(int $weekday, int $roomId, string $start, string $end, ?int $ignoreCourseId = null): ?ScheduleOverride
    {
        return ScheduleOverride::query()->with('course')
            ->where('type', 'rescheduled')
            ->whereIn('status', ['pending', 'approved'])
            ->where('room_id', $roomId)
            ->whereDate('new_date', '>=', today()->toDateString())
            ->where('start_time', '<', Times::normalize($end))
            ->where('end_time', '>', Times::normalize($start))
            ->when($ignoreCourseId, fn ($q) => $q->where('course_id', '!=', $ignoreCourseId))
            ->get()
            ->first(fn (ScheduleOverride $o) => $o->new_date->dayOfWeekIso === $weekday);
    }

    /** Bentrok untuk kuliah pengganti: dengan pengganti lain, atau jadwal rutin yang slotnya tidak sedang digantikan. */
    public static function override(CarbonInterface $newDate, int $roomId, string $start, string $end, int $courseId, ?int $ignoreOverrideId = null): ?string
    {
        $s = Times::normalize($start);
        $e = Times::normalize($end);

        $other = ScheduleOverride::query()->with('course')
            ->where('type', 'rescheduled')
            ->whereIn('status', ['pending', 'approved'])   // yang ditolak tidak menahan ruang
            ->whereDate('new_date', $newDate->toDateString())
            ->where('room_id', $roomId)
            ->where('start_time', '<', $e)
            ->where('end_time', '>', $s)
            ->when($ignoreOverrideId, fn ($q) => $q->where('id', '!=', $ignoreOverrideId))
            ->first();
        if ($other) {
            return "kuliah pengganti {$other->course->name} ({$other->start_hm}–{$other->end_hm})";
        }

        $regular = Course::query()
            ->where('is_active', true)
            ->where('weekday', $newDate->dayOfWeekIso)
            ->where('room_id', $roomId)
            ->where('id', '!=', $courseId)
            ->where('start_time', '<', $e)
            ->where('end_time', '>', $s)
            ->whereDoesntHave('overrides', fn ($q) => $q->where('status', 'approved')->whereDate('original_date', $newDate->toDateString()))
            ->first();

        return $regular ? "jadwal rutin {$regular->name} ({$regular->start_hm}–{$regular->end_hm})" : null;
    }
}
