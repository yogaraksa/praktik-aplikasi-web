@extends('layouts.app')
@section('title', 'Ruang')
@section('content')
<div class="page-head"><div><h1>Ruang Kuliah</h1><div class="muted">{{ $rooms->count() }} ruang</div></div>
    @can('manage-class')<a class="btn btn--primary" href="{{ route('rooms.create') }}">+ Tambah Ruang</a>@endcan</div>
<div class="table-wrap">
<table class="table">
    <tr><th>ID</th><th>Ruang</th><th>Kapasitas</th><th>Status</th><th>Dipakai</th><th>Aksi</th></tr>
    @forelse ($rooms as $room)
        <tr>
            <td>{{ $room->id }}</td><td>{{ $room->name }}</td><td>{{ $room->capacity }}</td>
            <td><x-badge :kind="$room->is_available ? 'aktif' : 'nonaktif'" /></td>
            <td>{{ $room->courses_count }} jadwal · {{ $room->overrides_count }} pengganti</td>
            <td><div class="row-actions">
                <a href="{{ route('rooms.show', $room) }}">Detail</a>
                @can('manage-class')
                <a href="{{ route('rooms.edit', $room) }}">Edit</a>
                <form method="POST" action="{{ route('rooms.destroy', $room) }}" onsubmit="return confirm('Hapus ruang {{ e($room->name) }}?')">
                    @csrf @method('DELETE')<button class="link-danger" type="submit">Hapus</button>
                </form>
                @endcan</div></td>
        </tr>
    @empty
        <tr><td colspan="6">Belum ada ruang.</td></tr>
    @endforelse
</table>
</div>
@endsection
