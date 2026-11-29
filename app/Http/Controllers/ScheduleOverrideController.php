<?php

namespace App\Http\Controllers;

use App\Http\Requests\ScheduleOverrideRequest;
use App\Models\Course;
use App\Models\Room;
use App\Models\ScheduleOverride;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ScheduleOverrideController extends Controller
{
    /** PJ Kelas melihat semua; mahasiswa melihat yang sudah disetujui + usulannya sendiri. */
    public function index(Request $request)
    {
        $user = $request->user();
        $overrides = ScheduleOverride::with(['course', 'room', 'user'])
            ->when(! $user->isPjKelas(), fn ($q) => $q->where(
                fn ($w) => $w->where('status', 'approved')->orWhere('user_id', $user->id)
            ))
            ->orderByRaw("case status when 'pending' then 0 else 1 end")
            ->orderByDesc('original_date')
            ->get();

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
        $data = $this->clean($request->validated());

        // user_id dan status ditentukan SERVER, bukan dari input form.
        $data['user_id'] = $request->user()->id;
        $data['status'] = $request->user()->isPjKelas() ? 'approved' : 'pending';

        ScheduleOverride::create($data);

        return redirect()->route('overrides.index')->with('success', $data['status'] === 'approved'
            ? 'Kuliah pengganti berhasil dipublikasikan.'
            : 'Usulan terkirim dan menunggu persetujuan PJ Kelas.');
    }

    public function edit(ScheduleOverride $override)
    {
        Gate::authorize('update', $override);

        return view('overrides.form', ['override' => $override, 'courses' => Course::orderBy('name')->pluck('name', 'id'), 'rooms' => Room::options()]);
    }

    public function update(ScheduleOverrideRequest $request, ScheduleOverride $override)
    {
        Gate::authorize('update', $override);

        $override->update($this->clean($request->validated()));

        return redirect()->route('overrides.index')->with('success', 'Kuliah pengganti berhasil diperbarui.');
    }

    public function destroy(ScheduleOverride $override)
    {
        Gate::authorize('delete', $override);

        $override->delete();

        return redirect()->route('overrides.index')->with('success', 'Kuliah pengganti dihapus; jadwal rutin kembali normal.');
    }

    public function approve(ScheduleOverride $override)
    {
        Gate::authorize('review', $override);
        $override->update(['status' => 'approved']);

        return back()->with('success', 'Usulan disetujui; kalender kelas sudah berubah.');
    }

    public function reject(ScheduleOverride $override)
    {
        Gate::authorize('review', $override);
        $override->update(['status' => 'rejected']);

        return back()->with('success', 'Usulan ditolak; ruang dan jam kembali bebas.');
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
