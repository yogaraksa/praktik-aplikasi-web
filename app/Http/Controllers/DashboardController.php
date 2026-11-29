<?php

namespace App\Http\Controllers;

use App\Models\ScheduleOverride;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $overrides = $user->isPjKelas() ? ScheduleOverride::query() : $user->overrides();
        $tasks = $user->tasks();

        return view('dashboard', [
            'user' => $user,
            'overrideTotal' => (clone $overrides)->count(),
            'overridePending' => (clone $overrides)->where('status', 'pending')->count(),
            'taskOpen' => (clone $tasks)->where('is_done', false)->count(),
            'taskTotal' => (clone $tasks)->count(),
            'waiting' => $user->isPjKelas() ? ScheduleOverride::with(['course', 'user'])->where('status', 'pending')->latest()->get() : collect(),
        ]);
    }
}
