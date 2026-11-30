<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoomRequest;
use App\Models\Room;

class RoomController extends Controller
{
    public function index()
    {
        // Halaman ini publik: usulan yang masih menunggu atau ditolak tidak boleh ikut terhitung.
        $rooms = Room::withCount(['courses', 'overrides as overrides_count' => fn ($q) => $q->where('status', 'approved')])->orderBy('name')->get();

        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('rooms.form', ['room' => new Room(['is_available' => true])]);
    }

    public function store(RoomRequest $request)
    {
        Room::create($request->validated());

        return redirect()->route('rooms.index')->with('success', 'Ruang berhasil ditambahkan.');
    }

    public function show(Room $room)
    {
        $room->load(['courses', 'overrides' => fn ($q) => $q->where('status', 'approved')->with('course')]);

        return view('rooms.show', compact('room'));
    }

    public function edit(Room $room)
    {
        return view('rooms.form', compact('room'));
    }

    public function update(RoomRequest $request, Room $room)
    {
        $room->update($request->validated());

        return redirect()->route('rooms.index')->with('success', 'Ruang berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        if ($room->courses()->exists() || $room->overrides()->exists()) {
            return back()->with('error', "Ruang {$room->name} masih dipakai jadwal atau kuliah pengganti, jadi tidak bisa dihapus.");
        }
        $room->delete();

        return redirect()->route('rooms.index')->with('success', 'Ruang berhasil dihapus.');
    }
}
