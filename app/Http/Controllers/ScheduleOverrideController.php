<?php

namespace App\Http\Controllers;

use App\Http\Requests\ScheduleOverrideRequest;
use App\Models\Course;
use App\Models\Room;
use App\Models\ScheduleOverride;
use Illuminate\Http\Request;

class ScheduleOverrideController extends Controller
{
    public function index()
    {
        $overrides = ScheduleOverride::with(['course', 'room'])->orderByDesc('original_date')->get();

        return view('overrides.index', compact('overrides'));
    }

    public function create(Request $request)
    {
        return view('overrides.form', [
            'override' => new ScheduleOverride(['type' => 'rescheduled', 'course_id' => $request->query('course_id')]),
            'courses' => Course::orderBy('name')->pluck('name', 'id'),
            'rooms' => Room::options(),
        ]);
    }

    public function store(ScheduleOverrideRequest $request)
    {
        ScheduleOverride::create($this->clean($request->validated()));

        return redirect()->route('overrides.index')->with('success', 'Kuliah pengganti berhasil dipublikasikan.');
    }

    public function edit(ScheduleOverride $override)
    {
        return view('overrides.form', ['override' => $override, 'courses' => Course::orderBy('name')->pluck('name', 'id'), 'rooms' => Room::options()]);
    }

    public function update(ScheduleOverrideRequest $request, ScheduleOverride $override)
    {
        $override->update($this->clean($request->validated()));

        return redirect()->route('overrides.index')->with('success', 'Kuliah pengganti berhasil diperbarui.');
    }

    public function destroy(ScheduleOverride $override)
    {
        $override->delete();

        return redirect()->route('overrides.index')->with('success', 'Kuliah pengganti dihapus; jadwal rutin kembali normal.');
    }

    /** Untuk "kelas ditiadakan", kolom jadwal baru dikosongkan. */
    private function clean(array $data): array
    {
        if ($data['type'] === 'cancelled') {
            $data['new_date'] = $data['start_time'] = $data['end_time'] = $data['room_id'] = null;
        }

        return $data;
    }
}
