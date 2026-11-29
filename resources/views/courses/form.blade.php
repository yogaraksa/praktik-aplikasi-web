@extends('layouts.app')
@section('title', $course->exists ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah')
@section('content')
<form class="panel narrow" method="POST" novalidate action="{{ $course->exists ? route('courses.update', $course) : route('courses.store') }}">
    @csrf @if ($course->exists) @method('PUT') @endif
    <h1>{{ $course->exists ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah' }}</h1>
    <x-field name="name" label="Nama mata kuliah" :value="$course->name" required />
    <x-field name="weekday" label="Hari" :options="\App\Models\Course::DAYS" :value="$course->weekday" required />
    <div class="row2">
        <x-field name="start_time" type="time" label="Jam mulai" :value="$course->start_hm" required />
        <x-field name="end_time" type="time" label="Jam selesai" :value="$course->end_hm" required />
    </div>
    <x-field name="room_id" label="Ruang" :options="['' => '— pilih —'] + $rooms" :value="$course->room_id" required />
    <x-field name="student_count" type="number" label="Jumlah mahasiswa" :value="$course->student_count" required hint="Harus muat di kapasitas ruang." />
    <label class="check"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $course->is_active))> Mata kuliah aktif</label>
    <div class="actions"><a class="btn" href="{{ route('courses.index') }}">Batal</a><button class="btn btn--primary" type="submit">Simpan</button></div>
</form>
@endsection
