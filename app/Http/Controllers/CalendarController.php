<?php

namespace App\Http\Controllers;

use App\Support\WeekCalendar;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        try {
            $base = CarbonImmutable::parse($request->query('week', 'today'));
        } catch (\Throwable) {
            $base = CarbonImmutable::today();
        }

        return view('calendar.index', WeekCalendar::build($base->startOfWeek(), $request->user()));
    }
}
