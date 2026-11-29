<?php

namespace App\Support;

use App\Models\Course;
use App\Models\ScheduleOverride;
use App\Models\Task;
use Carbon\CarbonImmutable;

/**
 * Menyusun kalender satu pekan (Senin–Sabtu) dari basis data.
 * Jadwal rutin tidak pernah diubah; pengganti hanya berlaku pada tanggalnya.
 *  - regular : kuliah rutin biasa
 *  - override: kartu kuliah pengganti di tanggal baru
 *  - vacated : slot rutin yang kosong karena dipindah
 *  - cancelled: slot rutin yang ditiadakan
 */
final class WeekCalendar
{
    public static function build(CarbonImmutable $monday): array
    {
        $from = $monday->toDateString();
        $to = $monday->addDays(5)->toDateString();

        $courses = Course::with('room')->where('is_active', true)->orderBy('start_time')->get();
        $overrides = ScheduleOverride::with(['course.room', 'room'])
            ->where(fn ($q) => $q->whereBetween('original_date', [$from, $to])->orWhereBetween('new_date', [$from, $to]))
            ->get();
        $tasks = Task::with('course')->whereBetween('due_date', [$from, $to])->orderBy('due_date')->orderBy('due_time')->get();

        $days = [];
        for ($i = 0; $i < 6; $i++) {
            $date = $monday->addDays($i);
            $ds = $date->toDateString();
            $items = collect();

            foreach ($courses->where('weekday', $i + 1) as $c) {
                $o = $overrides->first(fn ($o) => $o->course_id == $c->id && $o->original_date?->toDateString() === $ds);
                $kind = $o === null ? 'regular' : ($o->type === 'cancelled' ? 'cancelled' : 'vacated');
                $items->push(['kind' => $kind, 'time' => $c->start_time, 'course' => $c, 'override' => $o]);
            }
            foreach ($overrides->filter(fn ($o) => $o->type === 'rescheduled' && $o->new_date?->toDateString() === $ds) as $o) {
                $items->push(['kind' => 'override', 'time' => $o->start_time, 'course' => $o->course, 'override' => $o]);
            }

            $days[] = [
                'date' => $date,
                'items' => $items->sortBy('time')->values(),
                'tasks' => $tasks->filter(fn ($t) => $t->due_date->toDateString() === $ds)->values(),
            ];
        }

        return ['days' => $days, 'tasks' => $tasks, 'monday' => $monday];
    }
}
