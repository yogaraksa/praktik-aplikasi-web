@extends('layouts.app')
@section('title', $course->name)
@section('content')
@php use App\Support\Times; @endphp
<div class="narrow panel">
    <h1>{{ $course->name }}</h1> <x-badge :kind="$course->is_active ? 'aktif' : 'nonaktif'" />
    <dl style="margin:var(--sp-4) 0 0">
        <div class="kv"><dt>ID</dt><dd>{{ $course->id }}</dd></div>
        <div class="kv"><dt>Hari</dt><dd>{{ $course->day_name }}</dd></div>
        <div class="kv"><dt>Jam</dt><dd>{{ $course->start_hm }} – {{ $course->end_hm }}</dd></div>
        <div class="kv"><dt>Ruang</dt><dd>{{ $course->room->name }} (kapasitas {{ $course->room->capacity }}) · {{ $course->student_count }} mahasiswa</dd></div>
        <div class="kv"><dt>Pengganti</dt><dd>
            @forelse ($course->overrides as $o)
                {{ $o->type === 'cancelled' ? 'Ditiadakan' : 'Dipindah ke '.Times::label($o->new_date).' '.$o->start_hm.' · '.$o->room?->name }} (semula {{ Times::label($o->original_date) }})<br>
            @empty — @endforelse</dd></div>
        <div class="kv"><dt>Tugas</dt><dd>
            @forelse ($course->tasks as $t) {{ $t->title }} ({{ Times::label($t->due_date) }} {{ $t->due_hm }}){{ $t->is_done ? ' ✓' : '' }}<br> @empty — @endforelse</dd></div>
    </dl>
    <div class="actions">
        <a class="btn" href="{{ route('courses.index') }}">Kembali</a>
        <a class="btn" href="{{ route('overrides.create', ['course_id' => $course->id]) }}">Buat pengganti</a>
        <a class="btn btn--primary" href="{{ route('courses.edit', $course) }}">Edit</a>
    </div>
</div>
@endsection
