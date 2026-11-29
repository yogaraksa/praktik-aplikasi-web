<?php

use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ScheduleOverrideController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/calendar');

Route::get('/awal', function () {
    return view('awal');
});

Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');
Route::resource('rooms', RoomController::class);
Route::resource('courses', CourseController::class);
Route::resource('overrides', ScheduleOverrideController::class)->except('show')->parameters(['overrides' => 'override']);
Route::resource('tasks', TaskController::class)->except('show');
Route::patch('tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');
