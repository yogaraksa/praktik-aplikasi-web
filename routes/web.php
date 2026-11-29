<?php

use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ScheduleOverrideController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Alur request:  Route → Middleware (auth / role) → Controller → Policy → Model → Respons
|--------------------------------------------------------------------------
*/

Route::redirect('/', '/calendar');
Route::get('/awal', fn () => view('awal'));
Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');

// 1) Khusus PJ Kelas. HARUS di atas route publik, kalau tidak /courses/create dianggap courses/{course} (404).
Route::middleware(['auth', 'role:pj_kelas'])->group(function () {
    Route::resource('courses', CourseController::class)->except(['index', 'show']);
    Route::resource('rooms', RoomController::class)->except(['index', 'show']);
    Route::patch('overrides/{override}/approve', [ScheduleOverrideController::class, 'approve'])->name('overrides.approve');
    Route::patch('overrides/{override}/reject', [ScheduleOverrideController::class, 'reject'])->name('overrides.reject');
});

// 2) Publik: tamu boleh melihat daftar mata kuliah dan ruang.
Route::resource('courses', CourseController::class)->only(['index', 'show']);
Route::resource('rooms', RoomController::class)->only(['index', 'show']);

// 3) Wajib login (mahasiswa dan PJ Kelas). Hak atas data per baris dijaga Policy di controller.
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('overrides', ScheduleOverrideController::class)->except('show')->parameters(['overrides' => 'override']);
    Route::resource('tasks', TaskController::class)->except('show');
    Route::patch('tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
