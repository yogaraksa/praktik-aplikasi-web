@extends('layouts.app')
@section('title', $task->exists ? 'Edit Tugas' : 'Tambah Tugas')
@section('content')
<form class="panel narrow" method="POST" novalidate action="{{ $task->exists ? route('tasks.update', $task) : route('tasks.store') }}">
    @csrf @if ($task->exists) @method('PUT') @endif
    <h1>{{ $task->exists ? 'Edit Tugas' : 'Tambah Tugas' }}</h1>
    <x-field name="title" label="Judul tugas" :value="$task->title" required />
    <x-field name="course_id" label="Mata kuliah" :options="['' => '— pilih —'] + $courses->all()" :value="$task->course_id" required />
    <div class="row2">
        <x-field name="due_date" type="date" label="Tanggal tenggat" :value="$task->due_date?->toDateString()" required />
        <x-field name="due_time" type="time" label="Jam tenggat" :value="substr((string) $task->due_time, 0, 5)" required />
    </div>
    <x-field name="note" label="Catatan (opsional)" :value="$task->note" :rows="3" />
    @if ($errors->has('due_date') && str_contains($errors->first('due_date'), 'lewat'))
        <label class="check"><input type="checkbox" name="confirm_past" value="1" @checked(old('confirm_past'))> Tetap simpan walau tanggal sudah lewat</label>
    @endif
    <div class="actions"><a class="btn" href="{{ route('tasks.index') }}">Batal</a><button class="btn btn--primary" type="submit">Simpan Tugas</button></div>
</form>
@endsection
