@extends('layouts.app')
@section('title', 'Mata Kuliah')
@section('content')
<div class="page-head"><div><h1>Mata Kuliah (Jadwal Rutin)</h1><div class="muted">{{ $courses->count() }} mata kuliah</div></div>
    @can('manage-class')<a class="btn btn--primary" href="{{ route('courses.create') }}">+ Tambah Mata Kuliah</a>@endcan</div>
<div class="table-wrap">
<table class="table">
    <tr><th>ID</th><th>Mata kuliah</th><th>Hari</th><th>Jam</th><th>Ruang</th><th>Mhs</th><th>Status</th><th>Aksi</th></tr>
    @forelse ($courses as $course)
        <tr>
            <td>{{ $course->id }}</td><td>{{ $course->name }}</td><td>{{ $course->day_name }}</td>
            <td>{{ $course->start_hm }}–{{ $course->end_hm }}</td><td>{{ $course->room->name }}</td><td>{{ $course->student_count }}</td>
            <td><x-badge :kind="$course->is_active ? 'aktif' : 'nonaktif'" /></td>
            <td><div class="row-actions">
                <a href="{{ route('courses.show', $course) }}">Detail</a>
                @can('manage-class')
                <a href="{{ route('courses.edit', $course) }}">Edit</a>
                <form method="POST" action="{{ route('courses.destroy', $course) }}" onsubmit="return confirm('Hapus {{ e($course->name) }} beserta pengganti dan tugasnya?')">
                    @csrf @method('DELETE')<button class="link-danger" type="submit">Hapus</button>
                </form>
                @endcan</div></td>
        </tr>
    @empty
        <tr><td colspan="8">Belum ada mata kuliah.</td></tr>
    @endforelse
</table>
</div>
@endsection
