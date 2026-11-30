<?php

namespace App\Support;

use App\Models\Course;
use App\Models\ScheduleOverride;
use App\Models\Task;
use App\Models\User;
use Carbon\CarbonImmutable;

/**
 * Menyusun kalender satu pekan (Senin–Minggu; kuliah hanya Senin–Sabtu, tetapi tenggat tugas bisa jatuh di hari apa pun) dari basis data.
 * Jadwal rutin tidak pernah diubah; pengganti hanya berlaku pada tanggalnya.
 *  - regular : kuliah rutin biasa
 *  - override: kartu kuliah pengganti di tanggal baru
 *  - vacated : slot rutin yang kosong karena dipindah
 *  - cancelled: slot rutin yang ditiadakan
 */
final class WeekCalendar
{
    public static function build(CarbonImmutable $monday, ?User $user = null): array
    {
        $from = $monday->toDateString();
        $to = $monday->addDays(6)->toDateString();
        // whereDate: kolom tanggal tersimpan "Y-m-d 00:00:00", jadi whereBetween dengan batas "Y-m-d" melewatkan hari terakhir pekan.

        $courses = Course::with('room')->where('is_active', true)->orderBy('start_time')->get();
        $overrides = ScheduleOverride::with(['course.room', 'room'])
            ->where('status', 'approved')   // usulan yang masih pending/ditolak tidak mengubah kalender
            ->where(fn ($q) => $q
                ->where(fn ($r) => $r->whereDate('original_date', '>=', $from)->whereDate('original_date', '<=', $to))
                ->orWhere(fn ($r) => $r->whereDate('new_date', '>=', $from)->whereDate('new_date', '<=', $to)))
            ->get();
        // Tugas bersifat pribadi: tamu tidak melihat tugas siapa pun.
        $tasks = $user
            ? Task::with('course')->where('user_id', $user->id)->whereDate('due_date', '>=', $from)->whereDate('due_date', '<=', $to)->orderBy('due_date')->orderBy('due_time')->get()
            : collect();

        $days = [];
        for ($i = 0; $i < 7; $i++) {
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
