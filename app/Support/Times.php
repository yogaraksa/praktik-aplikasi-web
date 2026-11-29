<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;

/** Pembantu format waktu: semua jam disimpan sebagai HH:MM:SS agar perbandingan konsisten di MySQL maupun SQLite. */
final class Times
{
    public static function normalize(?string $time): ?string
    {
        return ($time === null || $time === '') ? null : Carbon::parse($time)->format('H:i:s');
    }

    public static function label(CarbonInterface|string|null $date): string
    {
        if ($date === null) {
            return '-';
        }
        $d = $date instanceof CarbonInterface ? $date : Carbon::parse($date);
        $days = [1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam', 5 => 'Jum', 6 => 'Sab', 7 => 'Min'];
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        return $days[$d->dayOfWeekIso].' '.$d->day.' '.$months[$d->month - 1];
    }
}
